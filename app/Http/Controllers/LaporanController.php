<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Daftar transaksi selesai untuk halaman Laporan (kasir dan superadmin).
     * Filter opsional: dari, sampai (YYYY-MM-DD) dan id_ruangan.
     */
    public function data(Request $request): JsonResponse
    {
        // Pastikan status booking sudah mengikuti jam sekarang
        if (method_exists(BookingController::class, 'sinkronStatus')) {
            BookingController::sinkronStatus();
        }

        $filter = $request->validate([
            'dari'       => 'nullable|date_format:Y-m-d',
            'sampai'     => 'nullable|date_format:Y-m-d',
            'id_ruangan' => 'nullable|integer',
        ]);

        // DITAMBAHKAN: kalau tanggal tidak difilter, tampilkan hanya transaksi hari ini
        if (empty($filter['dari']) && empty($filter['sampai'])) {
            $hariIni = Carbon::now('Asia/Jakarta')->toDateString();
            $filter['dari']   = $hariIni;
            $filter['sampai'] = $hariIni;
        }

        $query = DB::table('tr_booking as b')
            ->join('ms_customer as c', 'c.id_customer', '=', 'b.id_customer')
            ->join('ms_ruangan as r', 'r.id_ruangan', '=', 'b.id_ruangan')
            ->where('b.status_booking', 'Selesai')   // hanya transaksi selesai yang masuk laporan
            ->orderByDesc('b.tanggal_booking')
            ->orderByDesc('b.waktu_mulai')
            ->limit(1000);

        if (!empty($filter['dari'])) {
            $query->where('b.tanggal_booking', '>=', $filter['dari']);
        }

        if (!empty($filter['sampai'])) {
            $query->where('b.tanggal_booking', '<=', $filter['sampai']);
        }

        if (!empty($filter['id_ruangan'])) {
            $query->where('b.id_ruangan', $filter['id_ruangan']);
        }

        $baris = $query->get([
            'b.id_booking',
            'b.tanggal_booking',
            'b.waktu_mulai',
            'b.estimasi_selesai',
            'b.status_booking',
            'c.nama_customer',
            'c.no_telepon',
            'r.nama_ruangan',
            'r.tarif_per_jam',
        ]);

        $hasil = [];

        foreach ($baris as $b) {
            // Durasi dibulatkan ke jam, sama seperti riwayat booking
            $durasiDetik = max(0, $this->detik($b->estimasi_selesai) - $this->detik($b->waktu_mulai));
            $durasi = (int) round($durasiDetik / 3600);
            $total = (int) $b->tarif_per_jam * $durasi;

            $hasil[] = [
                'id'         => $b->id_booking,
                'tanggal'    => $b->tanggal_booking,
                'jam'        => substr($b->waktu_mulai, 0, 5),
                'pelanggan'  => $b->nama_customer,
                'telepon'    => $b->no_telepon,
                'ruangan'    => $b->nama_ruangan,
                'durasi'     => $durasi,
                'biayaSewa'  => $total,
                'totalBayar' => $total,
                'status'     => $b->status_booking,
            ];
        }

        return response()->json($hasil);
    }

    /**
     * "19:30:00" -> detik sejak tengah malam ("24:00:00" = 86400)
     */
    private function detik(string $waktu): int
    {
        $bagian = array_map('intval', explode(':', $waktu));

        return ($bagian[0] ?? 0) * 3600 + ($bagian[1] ?? 0) * 60 + ($bagian[2] ?? 0);
    }
}