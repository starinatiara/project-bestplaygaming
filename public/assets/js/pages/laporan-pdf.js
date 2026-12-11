/* =========================================================
   PS RENTAL - EXPORT LAPORAN KE PDF
   Membaca tabel dan ringkasan yang sedang tampil di halaman,
   jadi isi PDF selalu sama dengan layar (termasuk filter).
   Butuh: jspdf.umd.min.js dan jspdf.plugin.autotable.min.js
========================================================== */

(function () {
  "use strict";

  /* -------------------------------------------------------
     Helper
  ------------------------------------------------------- */

  function dua(n) {
    return String(n).padStart(2, "0");
  }

  // "2026-12-04" -> "04/12/2026"
  function formatTanggal(iso) {
    const b = String(iso).split("-");
    return b.length === 3 ? b[2] + "/" + b[1] + "/" + b[0] : iso;
  }

  function nilaiInput(id) {
    const el = document.getElementById(id);
    return el ? el.value : "";
  }

  function teksElemen(id) {
    const el = document.getElementById(id);
    return el ? el.textContent.replace(/\s+/g, " ").trim() : "";
  }

  // Isi satu sel tabel. Kalau sel berisi beberapa baris (nama + nomor HP), dipisah baris baru.
  function teksSel(td) {
    const blok = td.querySelectorAll("div");

    if (blok.length > 0) {
      return Array.prototype.map.call(blok, function (d) {
        return d.textContent.replace(/\s+/g, " ").trim();
      }).filter(Boolean).join("\n");
    }

    return td.textContent.replace(/\s+/g, " ").trim();
  }

  // Ambil baris data dari tabel (baris pesan "Memuat..." / "Tidak ada..." dilewati)
  function ambilBaris() {
    const hasil = [];
    const baris = document.querySelectorAll("#tabelLaporan tr");

    baris.forEach(function (tr) {
      const sel = tr.querySelectorAll("td");

      if (sel.length < 2) return;
      if (sel.length === 1 || (sel[0].colSpan && sel[0].colSpan > 1)) return;

      hasil.push(Array.prototype.map.call(sel, teksSel));
    });

    return hasil;
  }

  function teksPeriode() {
    const mulai = nilaiInput("filterTanggalMulai");
    const akhir = nilaiInput("filterTanggalAkhir");

    if (mulai || akhir) {
      return (mulai ? formatTanggal(mulai) : "awal") + " s/d " + (akhir ? formatTanggal(akhir) : "sekarang");
    }

    // Tanpa filter, halaman menampilkan transaksi hari ini
    if (/hari ini/i.test(teksElemen("badgeTotalData"))) {
      const d = new Date();
      return "Hari ini (" + dua(d.getDate()) + "/" + dua(d.getMonth() + 1) + "/" + d.getFullYear() + ")";
    }

    return "Semua periode";
  }

  function teksRuangan() {
    const select = document.getElementById("filterRuangan");
    if (!select || select.selectedIndex < 0) return "Semua Ruangan";
    return select.options[select.selectedIndex].textContent.trim();
  }

  function namaBrand() {
    const el = document.querySelector(".b-brand span") || document.querySelector(".brand");
    return el ? el.textContent.trim() : "PS Rental";
  }

  /* -------------------------------------------------------
     Pop up pesan (desain sama dengan pop up lain)
  ------------------------------------------------------- */

  function tampilPesan(judul, pesan) {
    if (!document.getElementById("pdfPopupStyle")) {
      const style = document.createElement("style");
      style.id = "pdfPopupStyle";
      style.textContent =
        ".pdf-overlay{position:fixed;top:0;right:0;bottom:0;left:0;z-index:2000;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,.5);opacity:0;visibility:hidden;transition:opacity .25s ease,visibility .25s ease}" +
        ".pdf-overlay.show{opacity:1;visibility:visible}" +
        ".pdf-box{width:100%;max-width:320px;background:#fff;border-radius:22px;padding:12px 8px 8px;text-align:center;box-shadow:0 25px 60px rgba(15,23,42,.25);transform:scale(.85) translateY(20px);transition:transform .25s ease}" +
        ".pdf-overlay.show .pdf-box{transform:scale(1) translateY(0)}" +
        ".pdf-icon{width:76px;height:76px;margin:18px auto;border-radius:50%;background:#fde8e8;color:#dc3545;display:flex;align-items:center;justify-content:center;font-size:36px;box-shadow:0 0 0 10px #fff4f4}" +
        ".pdf-title{font-size:17px;font-weight:700;color:#212529;margin:0 16px 8px}" +
        ".pdf-text{color:#6c757d;font-size:14px;margin:0;padding:0 16px}" +
        ".pdf-actions{padding:22px 16px 14px}" +
        ".pdf-btn{width:100%;padding:12px;border-radius:12px;font-weight:600;font-size:14px;cursor:pointer;font-family:inherit;background:#dc3545;border:1px solid #dc3545;color:#fff}" +
        ".pdf-btn:hover{background:#bb2d3b;border-color:#bb2d3b}";
      document.head.appendChild(style);
    }

    const overlay = document.createElement("div");
    overlay.className = "pdf-overlay";
    overlay.innerHTML =
      '<div class="pdf-box" role="dialog" aria-modal="true">' +
        '<div class="pdf-icon"><i class="ti ti-file-off"></i></div>' +
        '<p class="pdf-title"></p>' +
        '<p class="pdf-text"></p>' +
        '<div class="pdf-actions"><button type="button" class="pdf-btn">Oke</button></div>' +
      '</div>';

    overlay.querySelector(".pdf-title").textContent = judul;
    overlay.querySelector(".pdf-text").textContent = pesan;
    document.body.appendChild(overlay);

    function tutup() {
      overlay.classList.remove("show");
      setTimeout(function () { overlay.remove(); }, 250);
    }

    overlay.addEventListener("click", function (e) { if (e.target === overlay) tutup(); });
    overlay.querySelector(".pdf-btn").addEventListener("click", tutup);

    requestAnimationFrame(function () {
      requestAnimationFrame(function () { overlay.classList.add("show"); });
    });
  }

  /* -------------------------------------------------------
     Buat PDF
  ------------------------------------------------------- */

  function exportPdf() {
    if (!window.jspdf || !window.jspdf.jsPDF) {
      tampilPesan("Pustaka PDF Belum Termuat", "File jspdf belum terpasang di halaman ini. Hubungi pengelola sistem.");
      return;
    }

    const baris = ambilBaris();

    if (baris.length === 0) {
      tampilPesan("Tidak Ada Data", "Belum ada transaksi pada tampilan ini, jadi tidak ada yang bisa diexport.");
      return;
    }

    const doc = new window.jspdf.jsPDF({ orientation: "landscape", unit: "mm", format: "a4" });

    if (typeof doc.autoTable !== "function") {
      tampilPesan("Pustaka PDF Belum Lengkap", "File jspdf-autotable belum terpasang di halaman ini.");
      return;
    }

    const lebar = doc.internal.pageSize.getWidth();
    const sekarang = new Date();
    const waktuCetak =
      dua(sekarang.getDate()) + "/" + dua(sekarang.getMonth() + 1) + "/" + sekarang.getFullYear() +
      " " + dua(sekarang.getHours()) + ":" + dua(sekarang.getMinutes());
    const pencetak = localStorage.getItem("username") || "-";

    // ----- Kop -----
    doc.setFont("helvetica", "bold");
    doc.setFontSize(16);
    doc.setTextColor(59, 130, 246);
    doc.text(namaBrand(), 14, 16);

    doc.setFontSize(13);
    doc.setTextColor(31, 41, 55);
    doc.text("Laporan Transaksi Rental", 14, 24);

    doc.setFont("helvetica", "normal");
    doc.setFontSize(9);
    doc.setTextColor(90, 98, 110);
    doc.text("Periode  : " + teksPeriode(), 14, 30);
    doc.text("Ruangan  : " + teksRuangan(), 14, 35);
    doc.text("Dicetak  : " + waktuCetak + "  oleh " + pencetak, 14, 40);

    // ----- Kotak ringkasan -----
    const ringkasan = [
      ["Total Pendapatan", teksElemen("totalPendapatan") || "-"],
      ["Transaksi Selesai", teksElemen("totalTransaksi") || "-"],
      ["Total Jam Sewa", teksElemen("totalJam") || "-"]
    ];

    const jarak = 6;
    const lebarKotak = (lebar - 28 - jarak * 2) / 3;

    ringkasan.forEach(function (item, i) {
      const x = 14 + i * (lebarKotak + jarak);

      doc.setDrawColor(229, 231, 235);
      doc.setFillColor(248, 250, 252);
      doc.roundedRect(x, 45, lebarKotak, 16, 2, 2, "FD");

      doc.setFont("helvetica", "normal");
      doc.setFontSize(8.5);
      doc.setTextColor(107, 114, 128);
      doc.text(item[0], x + 4, 51);

      doc.setFont("helvetica", "bold");
      doc.setFontSize(12);
      doc.setTextColor(31, 41, 55);
      doc.text(item[1], x + 4, 58);
    });

    // ----- Tabel -----
    doc.autoTable({
      startY: 67,
      head: [["No", "Tanggal & Jam", "Pelanggan", "Ruangan", "Durasi", "Biaya Sewa", "Total Bayar", "Status"]],
      body: baris,
      foot: [["", "", "", "", "", "Total", teksElemen("totalPendapatan") || "-", ""]],
      showFoot: "lastPage",
      theme: "grid",
      margin: { left: 14, right: 14, bottom: 16 },
      styles: { font: "helvetica", fontSize: 8.5, cellPadding: 2.2, lineColor: [229, 231, 235], lineWidth: 0.2, textColor: [55, 65, 81], valign: "middle" },
      headStyles: { fillColor: [59, 130, 246], textColor: 255, fontStyle: "bold" },
      footStyles: { fillColor: [237, 244, 249], textColor: [31, 41, 55], fontStyle: "bold" },
      alternateRowStyles: { fillColor: [250, 251, 252] },
      columnStyles: {
        0: { cellWidth: 12, halign: "center" },
        4: { halign: "center" },
        5: { halign: "right" },
        6: { halign: "right", fontStyle: "bold" },
        7: { halign: "center" }
      },
      // Judul kolom dan baris total mengikuti perataan isi kolomnya
      didParseCell: function (data) {
        const rata = { 0: "center", 4: "center", 5: "right", 6: "right", 7: "center" };

        if ((data.section === "head" || data.section === "foot") && rata[data.column.index]) {
          data.cell.styles.halign = rata[data.column.index];
        }
      }
    });

    // ----- Nomor halaman -----
    const jumlahHalaman = doc.internal.getNumberOfPages();
    const tinggi = doc.internal.pageSize.getHeight();

    for (let i = 1; i <= jumlahHalaman; i++) {
      doc.setPage(i);
      doc.setFont("helvetica", "normal");
      doc.setFontSize(8);
      doc.setTextColor(140, 146, 156);
      doc.text("Halaman " + i + " dari " + jumlahHalaman, lebar - 14, tinggi - 8, { align: "right" });
      doc.text(namaBrand() + " - Laporan Transaksi", 14, tinggi - 8);
    }

    const stempel = sekarang.getFullYear() + dua(sekarang.getMonth() + 1) + dua(sekarang.getDate()) +
      "-" + dua(sekarang.getHours()) + dua(sekarang.getMinutes());

    doc.save("laporan-transaksi-" + stempel + ".pdf");
  }

  /* -------------------------------------------------------
     Pasang tombol "Export PDF" di samping badge jumlah data
  ------------------------------------------------------- */

  function pasangTombol() {
    const badge = document.getElementById("badgeTotalData");

    if (!badge || document.getElementById("btnExportPdf")) return;

    const tombol = document.createElement("button");
    tombol.type = "button";
    tombol.id = "btnExportPdf";
    tombol.className = "btn btn-outline-danger btn-sm";
    tombol.innerHTML = '<i class="ti ti-file-type-pdf me-1"></i> Export PDF';
    tombol.addEventListener("click", exportPdf);

    // Tombol dan badge dibungkus berdampingan di sisi kanan
    const pembungkus = document.createElement("div");
    pembungkus.className = "d-flex align-items-center gap-2";

    badge.parentNode.insertBefore(pembungkus, badge);
    pembungkus.appendChild(tombol);
    pembungkus.appendChild(badge);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", pasangTombol);
  } else {
    pasangTombol();
  }
})();