<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Riwayat Semua Transaksi</h2>
                    <p class="text-slate-500 text-sm mt-1">Arsip lengkap seluruh aktivitas laundry pelanggan.</p>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">ID / Tgl</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelanggan</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Paket</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Harga</th>
                                <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($transactions as $trx)
                            <tr class="hover:bg-slate-50/80 transition-all">
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700">#TRX-{{ $trx->id }}</div>
                                    <div class="text-[10px] text-slate-400 uppercase">{{ $trx->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700">{{ $trx->user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $trx->user->email }}</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="text-sm font-bold text-slate-700">{{ $trx->package->name }}</div>
                                    <div class="text-[10px] text-blue-500 font-bold uppercase">{{ $trx->weight }} kg</div>
                                </td>
                                <td class="px-8 py-5 text-blue-600 font-black">
                                    Rp{{ number_format($trx->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-8 py-5 text-center">
                                    @if($trx->status == 'pending')
                                        <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-amber-100 text-amber-700 border border-amber-200">Pending</span>
                                    @elseif($trx->status == 'process')
                                        <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-blue-100 text-blue-700 border border-blue-200">Proses</span>
                                    @else
                                        <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-10 text-center text-slate-400 font-medium">Belum ada data transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="px-8 py-4 bg-slate-50/30">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>