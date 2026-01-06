<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan halaman form order
    public function create($package_id)
    {
        $package = Package::findOrFail($package_id);
        return view('user.order.create', compact('package'));
    }

    // Menyimpan data pesanan ke database
    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required',
            'weight' => 'required|numeric|min:1',
        ]);

        $package = Package::find($request->package_id);
        $total_price = $package->price * $request->weight;

        Transaction::create([
            'user_id' => Auth::id(),
            'package_id' => $request->package_id,
            'weight' => $request->weight,
            'total_price' => $total_price,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat! Silakan antar pakaian Anda.');
    }

    public function index()
{
    $packages = Package::all();
    return view('user.order.index', compact('packages'));
}

public function history()
{
    $transactions = Transaction::where('user_id', auth()->id())
                    ->with('package')
                    ->latest()
                    ->get();
    return view('user.order.history', compact('transactions'));
}
}