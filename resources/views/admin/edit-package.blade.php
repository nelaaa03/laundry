<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-2xl shadow">
                <h3 class="text-lg font-bold mb-4">Edit Paket Laundry</h3>
                <form action="{{ route('admin.packages.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label>Nama Paket</label>
                        <input type="text" name="name" value="{{ $package->name }}" class="w-full rounded-lg border-slate-200">
                    </div>
                    <div class="mb-4">
                        <label>Harga</label>
                        <input type="number" name="price" value="{{ $package->price }}" class="w-full rounded-lg border-slate-200">
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>