<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-slate-50 relative overflow-hidden py-12 px-4 font-sans">
        <div class="absolute top-[-5%] left-[-5%] w-[400px] h-[400px] bg-blue-200/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-[300px] h-[300px] bg-indigo-200/20 rounded-full blur-3xl"></div>

        <div class="w-full max-w-lg z-10">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">MULAI SEKARANG ✨</h2>
                <p class="text-slate-500 font-medium mt-2">Daftar dan rasakan kemudahan laundry tanpa repot.</p>
            </div>

            <div class="bg-white p-10 rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-50">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="Budi Santoso" required autofocus>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                            <input type="email" name="email" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="budi@email.com" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                            <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="••••••••" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi</label>
                            <input type="password" name="password_confirmation" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-5 bg-blue-600 text-white font-black text-lg rounded-2xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 active:scale-95 transform">
                            Buat Akun Sekarang
                        </button>
                    </div>
                </form>

                <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>