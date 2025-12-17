<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParkingTransaction; // Panggil Model yang tadi dibuat
use Illuminate\Support\Str; // Untuk buat kode unik acak
use Carbon\Carbon; // Untuk hitung waktu

class ParkingController extends Controller
{
    // --- HALAMAN UTAMA USER ---
    public function index()
    {
        return view('parking_index'); // Kita akan buat view ini nanti
    }

    // --- KENDARAAN MASUK ---
    public function entry(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'license_plate' => 'required|string|max:15'
        ]);

        $plat = strtoupper($request->license_plate);

        // 2. Cek apakah mobil ini sedang parkir (belum keluar)
        $sedangParkir = ParkingTransaction::where('license_plate', $plat)
            ->where('status', 'parked')
            ->exists();

        if ($sedangParkir) {
            return back()->with('error', 'Mobil dengan plat ini masih tercatat parkir!');
        }

        // 3. Buat Kode Unik & Simpan 
        $kodeUnik = strtoupper(Str::random(6)); // Contoh: X7B9A2

        ParkingTransaction::create([
            'license_plate' => $plat,
            'unique_code'   => $kodeUnik,
            'entry_time'    => now(),
            'status'        => 'parked'
        ]);

        return back()->with('success', "BERHASIL MASUK! Kode Karcis: $kodeUnik");
    }

    // --- KENDARAAN KELUAR ---
    public function exit(Request $request)
    {
        // 1. Validasi Kode Karcis
        $request->validate([
            'unique_code' => 'required|exists:parking_transactions,unique_code'
        ]);

        // 2. Cari Data Parkir
        $data = ParkingTransaction::where('unique_code', $request->unique_code)
            ->where('status', 'parked') // Pastikan belum keluar
            ->first();

        if (!$data) {
            return back()->with('error', 'Kode salah atau kendaraan sudah keluar sebelumnya.');
        }

        // 3. Hitung Durasi & Biaya 
        $waktuMasuk = Carbon::parse($data->entry_time);
        $waktuKeluar = now();

        // Hitung selisih jam
        // Jika parkir 1 jam 5 menit, dihitung 2 jam (pembulatan ke atas)
        $durasiJam = $waktuMasuk->diffInHours($waktuKeluar);
        $sisaMenit = $waktuMasuk->diffInMinutes($waktuKeluar) % 60;

        if ($sisaMenit > 0 || $durasiJam == 0) {
            $durasiJam++; // Tambah 1 jam jika ada lebih menit atau baru masuk
        }

        $biaya = $durasiJam * 3000; // Tarif Rp 3.000 per jam 

        // 4. Update Database
        $data->update([
            'exit_time' => $waktuKeluar,
            'cost'      => $biaya,
            'status'    => 'out'
        ]);

        return back()->with('success', "KENDARAAN KELUAR. Total Biaya: Rp " . number_format($biaya));
    }

    // ADMIN PAGE & LAPORAN
    public function admin(Request $request)
    {
        $query = ParkingTransaction::query();

        // Filter Tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereDate('entry_time', '>=', $request->start_date)
                  ->whereDate('entry_time', '<=', $request->end_date);
        }

        $laporan = $query->orderBy('entry_time', 'desc')->get();

        return view('parking_admin', compact('laporan')); // Kita buat view ini nanti
    }

    // EXPORT CSV
    public function export(Request $request)
    {
        $query = ParkingTransaction::query();

        // Filter Tanggal (harus sama dengan filter di halaman admin)
        if ($request->start_date && $request->end_date) {
            $query->whereDate('entry_time', '>=', $request->start_date)
                  ->whereDate('entry_time', '<=', $request->end_date);
        }

        $data = $query->get();
        $filename = "laporan-parkir-" . date('Y-m-d-His') . ".csv";

        // Header agar browser mendownload file
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Fungsi untuk menulis isi CSV
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Tulis Judul Kolom
            fputcsv($file, ['No', 'Nomor Polisi', 'Kode Unik', 'Waktu Masuk', 'Waktu Keluar', 'Biaya', 'Status']);

            // Tulis Data
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->license_plate,
                    $row->unique_code,
                    $row->entry_time,
                    $row->exit_time,
                    $row->cost,
                    $row->status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}