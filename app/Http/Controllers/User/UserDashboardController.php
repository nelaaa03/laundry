<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Mengambil hanya 3 transaksi terakhir untuk ditampilkan sebagai ringkasan
        $recent_transactions = Transaction::where('user_id', $user->id)
            ->with('package')
            ->latest()
            ->take(3)
            ->get();

        // Menghitung jumlah pesanan yang masih dalam proses (opsional untuk statistik)
        $process_count = Transaction::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'process'])
            ->count();

        return view('dashboard', compact('user', 'recent_transactions', 'process_count'));
    }
}