<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 leading-tight tracking-tight">
                    {{ __('Admin Control Center') }}
                </h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Kelola operasional laundry Anda dengan data real-time.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Status Server:</span>
                <span
                    class="flex items-center bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-emerald-100">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                    Optimal
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Tambahan: Alert Notifikasi Sukses --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                    class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl shadow-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <span class="font-bold text-sm">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div
                    class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-50 group hover:border-blue-500 transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Pendapatan</h4>
                    <p class="text-2xl font-black text-slate-800 mt-1">
                        Rp{{ number_format($total_revenue, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-50">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pesanan Aktif</h4>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $active_orders }}</p>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-50">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Pelanggan</h4>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $total_users }}</p>
                </div>

                <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-50">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Selesai</h4>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $completed_orders }}</p>
                </div>
            </div>

            {{-- Table Section --}}
            <div
                class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div
                    class="p-8 border-b border-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">Transaksi Terbaru</h3>
                        <p class="text-sm text-slate-400 mt-1 font-medium">Pantau dan update status cucian masuk hari
                            ini.</p>
                    </div>
                    {{-- Link ke Semua Transaksi --}}
                    <a href="{{ route('admin.all-transactions') }}"
                        class="text-sm font-bold text-blue-600 hover:text-blue-700 bg-blue-50 px-5 py-2 rounded-xl transition-all">
                        Lihat Semua &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th
                                    class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    Pelanggan</th>
                                <th
                                    class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    Paket & Berat</th>
                                <th
                                    class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    Status</th>
                                <th
                                    class="px-8 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-slate-50/80 transition-all group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-3">
                                                {{ substr($trx->user->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-slate-800">{{ $trx->user->name }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">
                                                    TRX-{{ $trx->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-sm font-bold text-slate-700">{{ $trx->package->name }}</div>
                                        <div class="text-xs text-blue-500 font-semibold italic">{{ $trx->weight }} kg
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        @if ($trx->status == 'pending')
                                            <span
                                                class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-amber-100 text-amber-700 border border-amber-200">Menunggu</span>
                                        @elseif($trx->status == 'process')
                                            <span
                                                class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-blue-100 text-blue-700 border border-blue-200">Dicuci</span>
                                        @else
                                            <span
                                                class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <form action="{{ route('admin.transaction.update', $trx->id) }}"
                                            method="POST" class="inline-flex gap-2">
                                            @csrf
                                            @method('PATCH')

                                            @if ($trx->status == 'pending')
                                                {{-- Tombol Konfirmasi Langsung --}}
                                                <input type="hidden" name="status" value="done">
                                                <button type="submit"
                                                    onclick="return confirm('Konfirmasi pesanan ini sebagai Selesai?')"
                                                    class="text-[10px] font-black uppercase py-2 px-4 bg-emerald-500 text-white rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-600 transition-all active:scale-95">
                                                    Konfirmasi
                                                </button>
                                            @else
                                                <select name="status" onchange="this.form.submit()"
                                                    class="text-[10px] font-black uppercase py-1 px-3 bg-slate-100 border-none rounded-lg focus:ring-2 focus:ring-blue-500 cursor-pointer group-hover:bg-white transition-colors">
                                                    <option value="pending"
                                                        {{ $trx->status == 'pending' ? 'selected' : '' }}>Pending
                                                    </option>
                                                    <option value="process"
                                                        {{ $trx->status == 'process' ? 'selected' : '' }}>Proses
                                                    </option>
                                                    <option value="done"
                                                        {{ $trx->status == 'done' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-slate-200 mb-3" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            <p class="text-slate-400 font-bold text-sm uppercase tracking-widest">Belum
                                                ada transaksi hari ini</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
