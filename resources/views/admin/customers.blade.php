<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight mb-8">Data Pelanggan Terdaftar</h2>
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                            <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pesanan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($customers as $c)
                        <tr class="hover:bg-slate-50/80 transition-all">
                            <td class="px-8 py-5 flex items-center">
                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500 mr-3">{{ substr($c->name, 0, 1) }}</div>
                                <span class="font-bold text-slate-700">{{ $c->name }}</span>
                            </td>
                            <td class="px-8 py-5 text-slate-500 text-sm">{{ $c->email }}</td>
                            <td class="px-8 py-5 text-center">
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">{{ $c->transactions_count }}x Order</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>