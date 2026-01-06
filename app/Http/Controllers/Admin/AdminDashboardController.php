<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Package;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $total_revenue = Transaction::where('status', 'done')->sum('total_price');
        $active_orders = Transaction::whereIn('status', ['pending', 'process'])->count();
        $total_users = User::where('role', 'user')->count();
        $completed_orders = Transaction::where('status', 'done')->count();
        // Mengambil 10 data terbaru untuk dashboard agar tidak terlalu berat
        $transactions = Transaction::with(['user', 'package'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'total_revenue', 'active_orders', 'total_users', 'completed_orders', 'transactions'
        ));
    }

    public function packages() {
        $packages = Package::all();
        return view('admin.packages', compact('packages'));
    }

    public function customers() {
        $customers = User::where('role', 'user')->withCount('transactions')->get();
        return view('admin.customers', compact('customers'));
    }

    public function allTransactions() {
        // Pastikan nama file view adalah resources/views/admin/all-transactions.blade.php
        $transactions = Transaction::with(['user', 'package'])->latest()->paginate(10);
        return view('admin.all-transactions', compact('transactions'));
    }

    public function update(Request $request, $id) 
{
    $request->validate([
        'status' => 'required|in:pending,process,done'
    ]);

    $transaction = Transaction::findOrFail($id);

    $transaction->update([
        'status' => $request->status
    ]);
    
return redirect()->back()->with('success', 'Status transaksi TRX-' . $id . ' berhasil diperbarui!');}

// Menampilkan halaman edit
public function editPackage($id) {
    $package = Package::findOrFail($id);
    return view('admin.edit-package', compact('package'));
}

// Proses update data
public function updatePackage(Request $request, $id) {
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'description' => 'nullable'
    ]);

    $package = Package::findOrFail($id);
    $package->update($request->all());

    return redirect()->route('admin.packages')->with('success', 'Paket berhasil diperbarui!');
}

// Proses hapus data
public function deletePackage($id) {
    $package = Package::findOrFail($id);
    $package->delete();

    return redirect()->back()->with('success', 'Paket berhasil dihapus!');
}

public function createPackage()
{
    return view('admin.create-package');
}

public function storePackage(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'duration' => 'required|integer',
    ]);

    Package::create($request->all());

    return redirect()->route('admin.packages')->with('success', 'Paket baru berhasil ditambahkan!');
}

}