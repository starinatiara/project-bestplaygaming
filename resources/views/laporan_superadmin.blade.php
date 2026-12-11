<!DOCTYPE html>
<html lang="id">

<head>
  <title>Laporan | Best Play</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font -->
  <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}">

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">

  <style>
    .stat-box {
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-box:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }
    /* =====================================================
       DITAMBAHKAN: USER CARD + LOGOUT DI SAMPING (disamakan dengan halaman lain)
    ====================================================== */

    :root {
      --pc-sidebar-width: 280px;
    }

    .sidebar-user-row {
      display: flex;
      align-items: stretch;
      gap: 10px;
      margin: 0 15px 15px;
    }

    .sidebar-user-row .pc-user-card {
      flex: 1 1 auto;
      min-width: 0;
      margin: 0 !important;
      box-shadow: none;
      background: #f8f9fa;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
    }

    .sidebar-user-row .pc-user-card .card-body {
      padding: 16px;
    }

    .sidebar-logout-btn {
      flex: 0 0 54px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 16px;
      color: #dc3545;
      font-size: 22px;
      text-decoration: none;
      transition: 0.2s;
    }

    .sidebar-logout-btn:hover {
      background: #fde8e8;
      color: #dc3545;
    }

    /* =====================================================
       DITAMBAHKAN: POPUP KONFIRMASI LOGOUT
    ====================================================== */

    #logoutModal .modal-dialog {
      max-width: 380px;
    }

    #logoutModal .modal-content {
      border: 0;
      border-radius: 24px;
      padding: 18px 12px 10px;
      text-align: center;
      box-shadow: 0 25px 60px rgba(15, 23, 42, 0.25);
    }

    #logoutModal.modal.fade .modal-dialog {
      transform: scale(0.85) translateY(20px);
      transition: transform 0.25s ease, opacity 0.25s ease;
    }

    #logoutModal.modal.show .modal-dialog {
      transform: scale(1) translateY(0);
    }

    .logout-modal-ring {
      width: 120px;
      height: 120px;
      margin: 6px auto 14px;
      border-radius: 50%;
      background: #fff1f1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logout-modal-icon {
      width: 78px;
      height: 78px;
      border-radius: 50%;
      background: #fde8e8;
      color: #dc3545;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 38px;
    }

    .logout-modal-text {
      color: #6c757d;
      font-size: 15px;
      margin-bottom: 0;
    }

    .logout-modal-actions {
      display: flex;
      gap: 14px;
      padding: 24px 12px 12px;
    }

    .logout-modal-actions .btn {
      flex: 1;
      padding: 12px;
      border-radius: 12px;
      font-weight: 700;
    }

    .btn-logout-cancel {
      background: #f1f5f9;
      border: 1px solid #e5e7eb;
      color: #475569;
    }

    .btn-logout-cancel:hover {
      background: #e2e8f0;
      color: #1e293b;
    }

    .btn-logout-confirm {
      background: #dc3545;
      border: 1px solid #dc3545;
      color: #ffffff;
    }

    .btn-logout-confirm:hover {
      background: #bb2d3b;
      border-color: #bb2d3b;
      color: #ffffff;
    }
  </style>
</head>

<body
  data-pc-preset="preset-1"
  data-pc-sidebar-caption="true"
  data-pc-layout="vertical"
  data-pc-direction="ltr"
  data-pc-theme_contrast=""
  data-pc-theme="light">

  <!-- SIDEBAR SUPERADMIN-->
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">

      <!-- LOGO -->
      <div class="m-header">
        <a href="/dashboard" class="b-brand text-primary">
          <span class="fw-bold fs-4">Best Play</span>
        </a>
      </div>

      <!-- SIDEBAR CONTENT -->
      <div class="navbar-content">

        <!-- USER CARD + LOGOUT (satu baris) -->
        <div class="sidebar-user-row">

          <!-- USER CARD -->
          <div class="card pc-user-card" onclick="window.location.href='/profil'" style="cursor:pointer" title="Profil Saya">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <img src="{{ asset('assets/images/user/avatar-1.jpg') }}" class="user-avtar wid-45 rounded-circle" alt="user">
                </div>
                <div class="flex-grow-1 ms-3">
                  <h6 class="mb-0" id="sidebarUsername">Superadmin</h6>
                  <small class="text-muted" id="sidebarRole">Superadmin</small>
                </div>
              </div>
            </div>
          </div>

          <!-- LOGOUT (ikon, membuka popup) -->
          <a href="#"
             class="sidebar-logout-btn"
             title="Logout"
             aria-label="Logout"
             onclick="bukaPopupLogout(); return false;">
            <i class="ti ti-logout"></i>
          </a>

        </div>

        <!-- MENU -->
        <ul class="pc-navbar">
          <li class="pc-item pc-caption">
            <label>Menu</label>
          </li>

          <!-- Dashboard -->
          <li class="pc-item">
            <a href="/dashboard" class="pc-link">
              <span class="pc-micon">
                <i class="ti ti-home"></i>
              </span>
              <span class="pc-mtext">Dashboard</span>
            </a>
          </li>

          <!-- Ruangan -->
          <li class="pc-item">
            <a href="/ruanganAdmin" class="pc-link">
              <span class="pc-micon">
                <i class="ti ti-device-gamepad"></i>
              </span>
              <span class="pc-mtext">Ruangan</span>
            </a>
          </li>

          <!-- Data User -->
          <li class="pc-item">
            <a href="/user" class="pc-link">
              <span class="pc-micon">
                <i class="ti ti-users"></i>
              </span>
              <span class="pc-mtext">Data User</span>
            </a>
          </li>

          <!-- Laporan (Active) -->
          <li class="pc-item active">
            <a href="/superadmin/laporan" class="pc-link">
              <span class="pc-micon">
                <i class="ti ti-report"></i>
              </span>
              <span class="pc-mtext">Laporan</span>
            </a>
          </li>
        </ul>

      </div>
    </div>
  </nav>

  <!-- HEADER
  ======================================-->
  <header class="pc-header">
    <div class="header-wrapper">
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled mb-0">
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
        </ul>
      </div>

      <div class="ms-auto">
        <ul class="list-unstyled mb-0 d-flex align-items-center gap-3">
          <!-- Tanggal -->
          <li class="pc-h-item text-muted">
            <i class="ti ti-calendar me-1"></i>
            <span id="currentDate">-</span>
          </li>
          <!-- Jam -->
          <li class="pc-h-item text-muted">
            <i class="ti ti-clock me-1"></i>
            <span id="currentTime">-</span>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <!-- =========================================================
       MAIN CONTENT
  ========================================================== -->
  <div class="pc-container">
    <div class="pc-content">

      <!-- JUDUL HALAMAN -->
      <div class="row mb-3">
        <div class="col-12">
          <h4 class="mb-1">Laporan Transaksi</h4>
          <p class="text-muted mb-0">Rekapitulasi seluruh riwayat penyewaan, transaksi, dan pendapatan rental PlayStation.</p>
        </div>
      </div>

      <!-- KARTU RINGKASAN -->
      <div class="row mb-3">

        <!-- Total Pendapatan -->
        <div class="col-sm-6 col-xl-4 mb-3">
          <div class="card border-0 shadow-sm stat-box mb-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-light-primary text-primary me-3">
                  <i class="ti ti-wallet"></i>
                </div>
                <div>
                  <h6 class="text-muted mb-1 fs-6">Total Pendapatan</h6>
                  <h4 class="mb-0 fw-bold" id="totalPendapatan">Rp 0</h4>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Transaksi Selesai -->
        <div class="col-sm-6 col-xl-4 mb-3">
          <div class="card border-0 shadow-sm stat-box mb-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-light-success text-success me-3">
                  <i class="ti ti-circle-check"></i>
                </div>
                <div>
                  <h6 class="text-muted mb-1 fs-6">Transaksi Selesai</h6>
                  <h4 class="mb-0 fw-bold" id="totalTransaksi">0 Transaksi</h4>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Jam Sewa -->
        <div class="col-sm-6 col-xl-4 mb-3">
          <div class="card border-0 shadow-sm stat-box mb-0">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="stat-icon bg-light-warning text-warning me-3">
                  <i class="ti ti-clock"></i>
                </div>
                <div>
                  <h6 class="text-muted mb-1 fs-6">Total Jam Sewa</h6>
                  <h4 class="mb-0 fw-bold" id="totalJam">0 Jam</h4>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- FILTER PERIODE & RUANGAN -->
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="ti ti-filter me-1 text-primary"></i> Filter Periode &amp; Ruangan
          </h5>
        </div>

        <div class="card-body">
          <div class="row g-3 align-items-end">

            <div class="col-md-3">
              <label class="form-label small fw-semibold text-secondary">Tanggal Mulai</label>
              <input type="date" id="filterTanggalMulai" class="form-control" autocomplete="off">
            </div>

            <div class="col-md-3">
              <label class="form-label small fw-semibold text-secondary">Tanggal Akhir</label>
              <input type="date" id="filterTanggalAkhir" class="form-control" autocomplete="off">
            </div>

            <div class="col-md-3">
              <label class="form-label small fw-semibold text-secondary">Pilih Ruangan</label>
              <select id="filterRuangan" class="form-select" autocomplete="off">
                <option value="all" selected>Semua Ruangan</option>
              </select>
            </div>

            <div class="col-md-3">
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary flex-fill" id="btnTerapkan">
                  <i class="ti ti-search me-1"></i> Terapkan
                </button>
                <button type="button" class="btn btn-light" id="btnResetFilter" title="Reset filter">
                  <i class="ti ti-refresh"></i>
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- TABEL REKAP TRANSAKSI -->
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h5 class="mb-0">Data Rekap Transaksi Rental</h5>
          <span class="badge bg-light-primary text-primary px-3 py-2" id="badgeTotalData">
            Memuat data...
          </span>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal &amp; Jam</th>
                <th>Pelanggan</th>
                <th>Ruangan</th>
                <th>Durasi</th>
                <th>Biaya Sewa</th>
                <th>Total Bayar</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="tabelLaporan">
              <!-- Diisi otomatis oleh script di bawah -->
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <!-- =========================================================
       DITAMBAHKAN: POPUP KONFIRMASI LOGOUT (TENGAH HALAMAN)
  ========================================================== -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-label="Konfirmasi logout" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-body pb-0">
          <div class="logout-modal-ring">
            <div class="logout-modal-icon">
              <i class="ti ti-logout"></i>
            </div>
          </div>

          <p class="logout-modal-text">Apakah Anda yakin ingin logout?</p>
        </div>

        <div class="logout-modal-actions">
          <button type="button" class="btn btn-logout-cancel" data-bs-dismiss="modal">Tidak</button>
          <button type="button" class="btn btn-logout-confirm" id="confirmLogoutBtn">Ya</button>
        </div>

      </div>
    </div>
  </div>

  <!-- =========================================================
       JAVASCRIPT
  ========================================================== -->
  <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>
  <script src="{{ asset('assets/js/theme.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

  <!-- Script Logika Laporan -->
  <script>
    (function () {

      // ================= DATA (dari database) =================
      let dataLaporan = [];

      // DITAMBAHKAN: true jika filter tanggal kosong (server menampilkan hari ini saja)
      let modeHariIni = true;

    // Tanggal hari ini (jam komputer pengguna) dalam format YYYY-MM-DD
    function tanggalHariIni() {
      const d = new Date();
      const bulan = String(d.getMonth() + 1).padStart(2, "0");
      const hari = String(d.getDate()).padStart(2, "0");
      return d.getFullYear() + "-" + bulan + "-" + hari;
    }


      // ================= HELPER =================
      const rupiah = (angka) => "Rp " + Number(angka).toLocaleString("id-ID");

      // Cegah teks dari database dibaca sebagai HTML
      function esc(teks) {
        const div = document.createElement("div");
        div.textContent = teks == null ? "" : String(teks);
        return div.innerHTML;
      }

      // Isi pilihan ruangan dari database (tabel ms_ruangan)
      async function isiPilihanRuangan() {
        const select = document.getElementById("filterRuangan");

        try {
          const res = await fetch("/ruangan/data", { headers: { "Accept": "application/json" } });

          if (res.status === 401) {
            window.location.href = "/logout";
            return;
          }

          if (!res.ok) return;

          const ruangan = await res.json();

          // Hapus pilihan lama (selain "Semua Ruangan") supaya tidak ganda
          while (select.options.length > 1) select.remove(1);

          ruangan.forEach(function (r) {
            const option = document.createElement("option");
            option.value = r.id_ruangan;
            option.textContent = r.nama_ruangan;
            select.appendChild(option);
          });
        } catch (e) {
          // Kalau gagal, filter ruangan tetap hanya "Semua Ruangan"
        }
      }

      // Ambil transaksi selesai dari server sesuai filter
      async function muatLaporan() {
        const tbody = document.getElementById("tabelLaporan");

        tbody.innerHTML =
          '<tr><td colspan="8" class="text-center text-muted py-4">Memuat data...</td></tr>';

        const params = new URLSearchParams();
        // Kalau kedua tanggal kosong, otomatis isi dengan hari ini
      const hariIni = tanggalHariIni();
      if (!document.getElementById("filterTanggalMulai").value &&
          !document.getElementById("filterTanggalAkhir").value) {
        document.getElementById("filterTanggalMulai").value = hariIni;
        document.getElementById("filterTanggalAkhir").value = hariIni;
      }

      const mulai = document.getElementById("filterTanggalMulai").value;
        const akhir = document.getElementById("filterTanggalAkhir").value;
        const ruangan = document.getElementById("filterRuangan").value;

        modeHariIni = (mulai === hariIni && akhir === hariIni);

        if (mulai) params.set("dari", mulai);
        if (akhir) params.set("sampai", akhir);
        if (ruangan !== "all") params.set("id_ruangan", ruangan);

        try {
          const res = await fetch("/laporan/data" + (params.toString() ? "?" + params.toString() : ""), {
            headers: { "Accept": "application/json" }
          });

          if (res.status === 401) {
            window.location.href = "/logout";
            return;
          }

          if (!res.ok) {
            tbody.innerHTML =
              '<tr><td colspan="8" class="text-center text-danger py-4">Gagal memuat laporan.</td></tr>';
            return;
          }

          dataLaporan = await res.json();
          renderLaporan();
        } catch (e) {
          tbody.innerHTML =
            '<tr><td colspan="8" class="text-center text-danger py-4">Tidak dapat terhubung ke server.</td></tr>';
        }
      }


      // ================= FILTER =================
      function ambilDataTerfilter() {
        // Filter tanggal dan ruangan sudah diterapkan oleh server
        return dataLaporan;
      }

      // ================= RENDER =================
      function renderLaporan() {
        const data = ambilDataTerfilter();
        const tbody = document.getElementById("tabelLaporan");

        if (data.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="8" class="text-center text-muted py-4">
                ${modeHariIni ? "Belum ada transaksi selesai hari ini." : "Tidak ada transaksi pada filter yang dipilih."}
              </td>
            </tr>`;
        } else {
          tbody.innerHTML = data.map((d, i) => `
            <tr>
              <td>${i + 1}</td>
              <td>${esc(d.tanggal)} <span class="text-muted small">${esc(d.jam)}</span></td>
              <td>
                <div class="fw-semibold">${esc(d.pelanggan)}</div>
                <div class="text-muted small">${esc(d.telepon)}</div>
              </td>
              <td><span class="badge bg-light-info text-info">${esc(d.ruangan)}</span></td>
              <td>${d.durasi} Jam</td>
              <td>${rupiah(d.biayaSewa)}</td>
              <td class="fw-semibold text-primary">${rupiah(d.totalBayar)}</td>
              <td><span class="badge bg-light-success text-success">${esc(d.status)}</span></td>
            </tr>
          `).join("");
        }

        // Kartu ringkasan
        const totalPendapatan = data.reduce((sum, d) => sum + d.totalBayar, 0);
        const totalJam = data.reduce((sum, d) => sum + d.durasi, 0);

        document.getElementById("totalPendapatan").textContent = rupiah(totalPendapatan);
        document.getElementById("totalTransaksi").textContent = data.length + " Transaksi";
        document.getElementById("totalJam").textContent = totalJam + " Jam";
        document.getElementById("badgeTotalData").textContent =
          "Menampilkan " + data.length + " Data" + (modeHariIni ? " (Hari Ini)" : "");
      }

      function resetFilter() {
        document.getElementById("filterTanggalMulai").value = tanggalHariIni();
        document.getElementById("filterTanggalAkhir").value = tanggalHariIni();
        document.getElementById("filterRuangan").value = "all";
        muatLaporan();
      }

      // ================= TANGGAL & JAM =================
      function updateDateTime() {
        const now = new Date();

        document.getElementById("currentDate").textContent =
          now.toLocaleDateString("id-ID", {
            weekday: "long",
            year: "numeric",
            month: "long",
            day: "numeric"
          });

        document.getElementById("currentTime").textContent =
          now.toLocaleTimeString("id-ID", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit"
          });
      }

      // ================= LOGOUT (fallback) =================
      if (typeof window.logout !== "function") {
        window.logout = function () {
          if (confirm("Apakah Anda yakin ingin logout?")) {
            localStorage.removeItem("role");
            localStorage.removeItem("username");
            window.location.href = "/logout";
          }
        };
      }

      // ================= INIT =================
      document.addEventListener("DOMContentLoaded", function () {
        const username = localStorage.getItem("username");
        if (username) {
          document.getElementById("sidebarUsername").textContent = username;
        }

        document.getElementById("btnTerapkan").addEventListener("click", muatLaporan);
        document.getElementById("btnResetFilter").addEventListener("click", resetFilter);

        isiPilihanRuangan();
        resetFilter(); // mulai dari hari ini (kedua tanggal terisi hari ini)
        updateDateTime();
        setInterval(updateDateTime, 1000);
      });

    })();
  </script>

  <!-- =========================================================
       DITAMBAHKAN: SCRIPT POPUP LOGOUT
       Kode logout bawaan di atas TIDAK diubah. Saat "Ya" diklik,
       logout() bawaan dijalankan tanpa confirm bawaan browser.
  ========================================================== -->
  <script>
    function bukaPopupLogout() {
      bootstrap.Modal.getOrCreateInstance(
        document.getElementById("logoutModal")
      ).show();
    }

    document.getElementById("confirmLogoutBtn").addEventListener("click", function () {

      var confirmAsli = window.confirm;

      window.confirm = function () { return true; };

      try {

        if (typeof window.logout === "function") {

          window.logout();

        } else {

          localStorage.removeItem("role");
          localStorage.removeItem("username");
          window.location.href = "/logout";

        }

      } finally {

        window.confirm = confirmAsli;

      }

    });
  </script>

  <!-- Export PDF (jsPDF) -->
  <script src="{{ asset('assets/js/plugins/jspdf.umd.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/jspdf.plugin.autotable.min.js') }}"></script>
  <script src="{{ asset('assets/js/pages/laporan-pdf.js') }}"></script>

</body>

</html>