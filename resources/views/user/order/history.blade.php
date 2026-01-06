<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('Riwayat Cucian Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-blue-50 shadow-sm">
                    <p class="text-sm text-gray-500 font-medium uppercase">Total Pesanan</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $transactions->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-blue-50 shadow-sm">
                    <p class="text-sm text-gray-500 font-medium uppercase">Dalam Proses</p>
                    <p class="text-2xl font-bold text-yellow-600">
                        {{ $transactions->whereIn('status', ['pending', 'process'])->count() }}
                    </p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-blue-50 shadow-sm">
                    <p class="text-sm text-gray-500 font-medium uppercase">Selesai</p>
                    <p class="text-2xl font-bold text-green-600">
                        {{ $transactions->where('status', 'success')->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-blue-50 rounded-3xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Order / Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Paket</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Berat (Kg)</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total Harga</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-blue-50/30 transition duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">#TRX-{{ $trx->id }}</div>
                                        <div class="text-xs text-gray-400">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-700 font-medium">{{ $trx->package->name }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $trx->weight }} kg
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-blue-700">
                                        Rp{{ number_format($trx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($trx->status == 'pending')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 uppercase">
                                                <span class="w-2 h-2 mr-2 rounded-full bg-yellow-400 animate-pulse"></span>
                                                Menunggu
                                            </span>
                                        @elseif($trx->status == 'process')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 uppercase">
                                                <span class="w-2 h-2 mr-2 rounded-full bg-blue-400 animate-spin"></span>
                                                Dicuci
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 uppercase">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <span class="text-5xl mb-4">📭</span>
                                            <p class="text-gray-400 italic">Kamu belum pernah melakukan pemesanan.</p>
                                            <a href="{{ route('order.index') }}" class="mt-4 text-blue-600 font-bold hover:underline">Pesan sekarang?</a>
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