<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            Konfirmasi Pesanan: {{ $package->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-blue-50">
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="package_id" value="{{ $package->id }}">

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">Estimasi Berat (Kg)</label>
                        <input type="number" name="weight" step="0.1" min="1" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Contoh: 2.5">
                        <p class="mt-2 text-xs text-gray-400 font-italic">*Harga per kg: Rp{{ number_format($package->price, 0, ',', '.') }}</p>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-lg mb-6">
                        <p class="text-sm text-blue-800 font-medium">Informasi Penting:</p>
                        <p class="text-xs text-blue-600 mt-1">Berat akhir akan dihitung kembali oleh admin saat pakaian diterima di outlet.</p>
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('dashboard') }}" class="text-gray-500 text-sm font-medium">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition">
                            Buat Pesanan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>