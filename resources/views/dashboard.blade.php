<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-blue-900 leading-tight tracking-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div class="md:col-span-2 relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-500 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-blue-200">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-blue-400/20 rounded-full blur-xl"></div>

                    <div class="relative z-10">
                        <span class="bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-4 inline-block">
                            Premium Laundry Service
                        </span>
                        <h3 class="text-4xl font-extrabold mb-3">Selamat Datang, {{ explode(' ', $user->name)[0] }}! ✨</h3>
                        <p class="text-blue-50 text-lg opacity-90 max-w-md leading-relaxed">
                            Pakaian kotor menumpuk? Serahkan pada kami dan nikmati waktu luangmu dengan tenang.
                        </p>
                        <div class="mt-8">
                            <a href="{{ route('order.index') }}" class="inline-flex items-center bg-white text-blue-600 px-8 py-4 rounded-2xl font-bold hover:bg-blue-50 transition-all duration-300 transform hover:-translate-y-1 shadow-lg active:scale-95">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Mulai Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-8 border border-blue-50 shadow-xl shadow-slate-200/50 flex flex-col justify-center items-center text-center group hover:border-blue-200 transition-all duration-300">
                    <div class="w-20 h-20 bg-blue-50 rounded-3xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-500">
                        <span class="text-5xl">🧺</span>
                    </div>
                    <h4 class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em]">Sedang Diproses</h4>
                    <span class="text-6xl font-black text-slate-800 mt-2 tabular-nums">{{ $process_count }}</span>
                    <div class="mt-4 flex items-center text-xs font-medium text-blue-500 bg-blue-50 px-3 py-1 rounded-full">
                        <span class="relative flex h-2 w-2 mr-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Live Update
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">Pesanan Terakhir</h3>
                        <p class="text-sm text-slate-400 mt-1 font-medium">Pantau status cucian terbarumu secara real-time</p>
                    </div>
                    <a href="{{ route('order.history') }}" class="group flex items-center bg-slate-50 px-5 py-2.5 rounded-xl text-sm font-bold text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-300">
                        Lihat Semua 
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Detail Paket</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-widest">Berat</th>
                                <th class="px-8 py-4 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($recent_transactions as $trx)
                                <tr class="hover:bg-blue-50/30 transition-all duration-200 group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mr-4 group-hover:bg-white transition-colors">
                                                <svg class="w-5 h-5 text-slate-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-slate-800">{{ $trx->package->name }}</div>
                                                <div class="text-xs text-slate-400 font-medium mt-0.5">{{ $trx->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">
                                            {{ $trx->weight }} kg
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        @if($trx->status == 'pending')
                                            <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-amber-100 text-amber-700 border border-amber-200">Menunggu</span>
                                        @elseif($trx->status == 'process')
                                            <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-blue-100 text-blue-700 border border-blue-200">Dicuci</span>
                                        @else
                                            <span class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200 font-sans">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 8-8-8"></path></svg>
                                            </div>
                                            <p class="text-slate-400 font-medium">Belum ada aktivitas transaksi.</p>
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