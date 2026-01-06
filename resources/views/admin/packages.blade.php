<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl shadow-lg font-bold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Daftar Paket Laundry</h2>
                {{-- Link ke halaman tambah paket --}}
                <a href="{{ route('admin.packages.create') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 transition inline-block">
                    + Tambah Paket Baru
                </a>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th
                                    class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    Nama Paket</th>
                                <th
                                    class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    Harga /Kg</th>
                                <th
                                    class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    Estimasi</th>
                                <th
                                    class="px-8 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach ($packages as $p)
                                <tr class="hover:bg-slate-50/80 transition-all group">
                                    <td class="px-8 py-5 font-bold text-slate-700">{{ $p->name }}</td>
                                    <td class="px-8 py-5 text-blue-600 font-black">
                                        Rp{{ number_format($p->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-8 py-5 text-slate-500 text-sm">{{ $p->duration }} Hari</td>
                                    <td class="px-8 py-5 text-right">
                                        {{-- Container Aksi agar tombol sejajar --}}
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{ route('admin.packages.edit', $p->id) }}"
                                                class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase transition shadow-md shadow-amber-100">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.packages.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus paket {{ $p->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase transition shadow-md shadow-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
