<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AbsensiExport;

class AdminController extends Controller
{
    public function index(Request $request)
{
    $query = Absensi::with('user');

    // ✅ FILTER TANGGAL
    if ($request->filled('tanggal')) {
        // Jika admin memilih tanggal manual
        $query->whereDate('tanggal', $request->tanggal);
    } else {
        // DEFAULT: Jika baru buka halaman, filter otomatis hari ini saja
        $query->whereDate('tanggal', \Carbon\Carbon::today());
    }

    // ✅ FILTER NAMA
    if ($request->filled('name')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->name . '%');
        });
    }

    $data = $query->latest()->get();
    $users = User::all();

    return view('admin.dashboard', [
        'data' => $data,
        'users' => $users
    ]);
}

    public function detail($id)
    {
        $data = Absensi::with('user')
            ->where('user_id', $id)
            ->latest()
            ->get();

        return view('admin.detail', compact('data'));
    }

    public function edit($id)
    {
        $data = Absensi::findOrFail($id);
        return view('admin.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Absensi::findOrFail($id);

        $data->update([
            'jam_datang' => $request->jam_datang,
            'status_datang' => $request->status_datang,
            'jam_pulang' => $request->jam_pulang,
            'status_pulang' => $request->status_pulang
        ]);

        return redirect('/admin')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $data = Absensi::findOrFail($id);
        $data->delete();

        return redirect('/admin')->with('success', 'Data berhasil dihapus!');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new AbsensiExport($request->tanggal, $request->user),
            'absensi.xlsx'
        );
    }
}