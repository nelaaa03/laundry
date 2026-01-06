<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-slate-50 relative overflow-hidden font-sans">
        <div class="absolute top-[-10%] right-[-10%] w-[400px] h-[400px] bg-blue-200/40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[300px] h-[300px] bg-indigo-200/30 rounded-full blur-3xl"></div>

        <div class="w-full max-w-md z-10">
            <div class="flex flex-col items-center mb-10">
                <div class="bg-blue-600 p-3 rounded-2xl shadow-xl shadow-blue-200 mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight uppercase">Masuk Ke Akun</h2>
                <p class="text-slate-500 font-medium mt-1 text-sm text-center px-6">Nikmati layanan laundry premium dengan satu klik.</p>
            </div>

            <div class="bg-white/70 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border border-white">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                        <input type="email" name="email" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-700" placeholder="nama@email.com" required autofocus>
                    </div>

                    <div>
                        <div class="flex justify-between mb-2 ml-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-blue-600 uppercase tracking-tighter hover:underline">Lupa?</a>
                            @endif
                        </div>
                        <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-700" placeholder="••••••••" required>
                    </div>

                    <div class="flex items-center ml-1">
                        <input type="checkbox" name="remember" class="rounded-lg border-slate-200 text-blue-600 focus:ring-blue-500 shadow-sm">
                        <span class="ml-3 text-sm font-semibold text-slate-500">Ingat Saya</span>
                    </div>

                    <button type="submit" class="w-full py-5 bg-blue-600 text-white font-black text-lg rounded-2xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 active:scale-95">
                        Log In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm font-medium text-slate-500">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>