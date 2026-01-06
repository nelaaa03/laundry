<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                <h2 class="text-xl font-black text-slate-800 mb-6">Tambah Paket Laundry Baru</h2>

                <form action="{{ route('admin.packages.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-black uppercase text-slate-400 mb-2 tracking-widest">Nama
                                Paket</label>
                            <input type="text" name="name"
                                class="w-full rounded-2xl border-slate-100 bg-slate-50 focus:ring-blue-500"
                                placeholder="Contoh: Cuci Kering Setrika" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-black uppercase text-slate-400 mb-2 tracking-widest">Harga
                                    per Kg</label>
                                <input type="number" name="price"
                                    class="w-full rounded-2xl border-slate-100 bg-slate-50" placeholder="7000" required>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-black uppercase text-slate-400 mb-2 tracking-widest">Estimasi
                                    (Hari)</label>
                                <input type="number" name="duration"
                                    class="w-full rounded-2xl border-slate-100 bg-slate-50" placeholder="2" required>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all mt-6">
                            Simpan Paket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
