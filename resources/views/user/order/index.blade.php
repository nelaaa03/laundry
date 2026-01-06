<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-blue-900 leading-tight tracking-tight">
                    {{ __('Pilih Layanan Terbaik') }}
                </h2>
                <p class="text-sm text-slate-500 font-medium mt-1">Hasil bersih, wangi, dan rapi dalam sekejap.</p>
            </div>
            <a href="{{ route('order.history') }}" class="inline-flex items-center text-sm font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-xl hover:bg-blue-100 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Riwayat Pesanan
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($packages as $package)
                    <div class="group relative bg-white rounded-[2.5rem] p-2 shadow-xl shadow-slate-200/60 border border-slate-100 hover:border-blue-300 transition-all duration-500 hover:-translate-y-2">
                        
                        @if($loop->first)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-orange-400 to-pink-500 text-white text-[10px] font-black uppercase tracking-widest px-4 py-1.5 rounded-full shadow-lg z-10">
                            Paling Laris 🔥
                        </div>
                        @endif

                        <div class="p-8">
                            <div class="flex items-center justify-between mb-8">
                                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                </div>
                                <div class="text-right">
                                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Mulai dari</span>
                                    <span class="text-3xl font-black text-slate-800">Rp{{ number_format($package->price, 0, ',', '.') }}</span>
                                    <span class="text-sm font-bold text-slate-400">/kg</span>
                                </div>
                            </div>

                            <h4 class="text-2xl font-extrabold text-slate-800 mb-3">{{ $package->name }}</h4>
                            <p class="text-slate-500 text-sm leading-relaxed mb-8 h-12 overflow-hidden">
                                {{ $package->description ?? 'Layanan pencucian profesional dengan teknik terbaru untuk hasil maksimal.' }}
                            </p>

                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center text-sm text-slate-600 font-medium">
                                    <svg class="w-5 h-5 text-emerald-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Deterjen Antiseptik
                                </li>
                                <li class="flex items-center text-sm text-slate-600 font-medium">
                                    <svg class="w-5 h-5 text-emerald-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                    Setrika Uap Presisi
                                </li>
                            </ul>

                            <a href="{{ route('order.create', $package->id) }}" class="flex items-center justify-center w-full py-4 bg-slate-900 text-white rounded-[1.5rem] font-bold group-hover:bg-blue-600 transition-all duration-300 shadow-xl shadow-slate-200 group-hover:shadow-blue-200">
                                Pilih Paket
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-20 bg-white rounded-[3rem] p-10 shadow-sm border border-slate-100 flex flex-col md:flex-row items-center gap-10">
                <div class="w-24 h-24 bg-blue-600 rounded-[2rem] flex flex-shrink-0 items-center justify-center shadow-lg shadow-blue-200 rotate-12">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h5 class="text-xl font-extrabold text-slate-800 mb-2">Punya Pertanyaan Khusus?</h5>
                    <p class="text-slate-500 leading-relaxed">
                        Berat pakaian akan divalidasi kembali oleh kurir saat penjemputan menggunakan timbangan digital akurat. 
                        Pastikan tidak ada barang berharga yang tertinggal di saku pakaian Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>