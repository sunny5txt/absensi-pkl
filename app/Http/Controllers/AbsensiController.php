<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::where('user_id', auth()->id());
        $tanggal = $request->filled('tanggal') ? $request->tanggal : Carbon::today()->toDateString();
        $query->whereDate('tanggal', $tanggal);
        $data = $query->latest()->get();
        
        return view('user.absensi', compact('data', 'tanggal'));
    }

    // --- JANGAN DIHAPUS: Fungsi untuk menampilkan form absen ---
    public function create()
    {
        $tanggal = Carbon::today()->toDateString();
        return view('user.form', compact('tanggal'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) { return redirect('/login'); }

        $now = Carbon::now();
        $tanggal = $now->toDateString();
        $deptInput = $request->departemen;

        // --- LOGIKA DATANG (Toleransi Telat 30 Menit) ---
        if ($now->between('06:30', '09:00')) {
            $batasTepatWaktu = '08:00'; 
            $shiftNama = 'Morning';
        } elseif ($now->between('10:30', '13:00')) {
            $batasTepatWaktu = '11:30'; 
            $shiftNama = 'Middle';
        } elseif ($now->between('13:30', '16:00')) {
            $batasTepatWaktu = '14:30'; 
            $shiftNama = 'Evening';
        } else {
            return back()->with('error', 'Bukan waktu absen datang.')->withInput();
        }

        $cek = Absensi::where('user_id', auth()->id())->whereDate('tanggal', $tanggal)->first();
        if ($cek) { return back()->with('error', 'Sudah absen datang!'); }

        $distance = $this->distance($request->lat, $request->lng, -6.5652, 106.7893);
        if ($distance > 2000) { return back()->with('error', 'Di luar area hotel!'); }

        $status = ($now->lte($now->copy()->setTimeFromTimeString($batasTepatWaktu))) ? 'hadir' : 'telat';

        Absensi::create([
            'user_id' => auth()->id(),
            'hari' => $now->translatedFormat('l'),
            'tanggal' => $tanggal,
            'asal_sekolah' => $request->asal_sekolah,
            'departemen' => $deptInput,
            'lokasi' => $request->lat . ',' . $request->lng,
            'jam_datang' => $now->format('H:i'),
            'status_datang' => $status
        ]);

        return redirect('/absensi/success')->with('success', "Absen $shiftNama Berhasil!");
    }

    public function pulang($id, Request $request)
    {
        $now = Carbon::now();
        $absen = Absensi::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if ($absen->jam_pulang) { return back()->with('error', 'Sudah absen pulang!'); }

        $jamDatang = Carbon::parse($absen->jam_datang);

        // --- LOGIKA PULANG (Bisa absen mulai jam pulang s/d 30 menit setelahnya) ---
        if ($jamDatang->between('06:30', '09:00')) {
            $pulangMulai = '15:00';
            $pulangAkhir = '17:30';
            $msg = 'Jadwal pulang Morning adalah jam 15:00 - 17:30';
        } elseif ($jamDatang->between('10:30', '13:00')) {
            $pulangMulai = '19:00';
            $pulangAkhir = '19:30';
            $msg = 'Jadwal pulang Middle adalah jam 19:00 - 19:30';
        } elseif ($jamDatang->between('13:30', '16:00')) {
            $pulangMulai = '23:00';
            $pulangAkhir = '23:30';
            $msg = 'Jadwal pulang Evening adalah jam 23:00 - 23:30';
        } else {
            return back()->with('error', 'Shift tidak dikenali.');
        }

        if (!$now->between($pulangMulai, $pulangAkhir)) {
            return back()->with('error', $msg);
        }

        $distance = $this->distance($request->lat, $request->lng, -6.5652, 106.7893);
        if ($distance > 2000) { return back()->with('error', 'Di luar area hotel!'); }

        $absen->update([
            'jam_pulang' => $now->format('H:i'),
            'status_pulang' => 'hadir'
        ]);

        return redirect('/absensi/success')->with('success', 'Absen pulang berhasil!');
    }

    private function distance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }
}