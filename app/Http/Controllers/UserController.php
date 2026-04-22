<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    public function dashboard()
    {
        // Kita gunakan nama variabel $data agar cocok dengan file Blade kamu
        $data = Absensi::where('user_id', auth()->id())
                        ->latest()
                        ->take(5)
                        ->get();

        // Kirim variabel 'data' ke view dashboard
        return view('user.dashboard', compact('data'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        // Bersihkan session agar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}