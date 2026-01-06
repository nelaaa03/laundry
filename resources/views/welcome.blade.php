<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CepatLaundry - Premium Laundry Service</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
        }

        /* Animasi untuk bounce lembut */
        @keyframes soft-bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-soft {
            animation: soft-bounce 4s ease-in-out infinite;
        }
    </style>
</head>

<body class="antialiased bg-slate-50 font-sans text-slate-900">
    <div class="fixed top-0 left-0 w-full h-full -z-10 overflow-hidden">
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-blue-200/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[400px] h-[400px] bg-indigo-200/20 rounded-full blur-3xl">
        </div>
    </div>

    <nav class="sticky top-0 z-50 glass border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div
                        class="bg-blue-600 p-2 rounded-2xl shadow-lg shadow-blue-200 group-hover:rotate-12 transition-transform duration-300">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                            </path>
                        </svg>
                    </div>
                    <span class="font-black text-2xl tracking-tighter text-blue-950 uppercase">Cepat<span
                            class="text-blue-600">Laundry</span></span>
                </div>

                <div class="flex items-center space-x-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-5 py-2.5 text-blue-600 font-bold hover:bg-blue-50 rounded-2xl transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 active:scale-95">Daftar</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="flex-1 text-center lg:text-left">
                    <div
                        class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-4 py-2 rounded-full text-sm font-bold mb-6 border border-blue-100">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                        </span>
                        Layanan Tercepat di Kota Anda
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black text-slate-900 leading-[1.1] mb-8 tracking-tight">
                        Pakaian Bersih <br> <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">Tanpa
                            Perlu Antre.</span>
                    </h1>
                    <p class="text-xl text-slate-500 mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Solusi laundry profesional dengan teknologi modern. Pesan online sekarang, kurir kami jemput di
                        depan pintu Anda.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('login') }}"
                            class="px-10 py-5 bg-blue-600 text-white font-black text-lg rounded-[2rem] hover:bg-blue-700 transition-all shadow-2xl shadow-blue-200 transform hover:-translate-y-1 text-center">
                            Pesan Sekarang — Gratis Jemput
                        </a>
                    </div>
                </div>

                <div class="flex-1 relative">
                    <div class="animate-float relative z-10">
                        <div class="bg-white p-4 rounded-[3rem] shadow-2xl border border-white">
                            <img src="{{ asset('img/laundry.jpg') }}" alt="Laundry Modern"
                                class="rounded-[2.5rem] w-full h-[450px] object-cover shadow-2xl">
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 bg-white p-6 rounded-3xl shadow-xl z-20 border border-slate-50 animate-soft">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 shadow-inner">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-black text-xl text-slate-800">4.9/5</p>
                                <p class="text-sm text-slate-400 font-bold">Kepuasan Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-32">
                <div
                    class="group bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:rotate-6 transition-all shadow-inner">
                        ⚡</div>
                    <h3 class="font-extrabold text-2xl mb-3 text-slate-900 leading-tight tracking-tight">Proses Kilat
                    </h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Sistem manajemen cerdas memastikan cucian Anda
                        selesai tepat waktu tanpa keterlambatan.</p>
                </div>

                <div
                    class="group bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:bg-emerald-500 group-hover:rotate-6 transition-all shadow-inner">
                        💰</div>
                    <h3 class="font-extrabold text-2xl mb-3 text-slate-900 leading-tight tracking-tight">Harga Jujur
                    </h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Sistem timbangan digital transparan. Mulai
                        dari Rp 5.000/kg dengan kualitas hasil premium.</p>
                </div>

                <div
                    class="group bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:scale-110 group-hover:bg-orange-500 group-hover:rotate-6 transition-all shadow-inner">
                        🚚</div>
                    <h3 class="font-extrabold text-2xl mb-3 text-slate-900 leading-tight tracking-tight">Antar Jemput
                    </h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Anda cukup di rumah saja. Kurir kami akan
                        datang menjemput dan mengantar kembali pakaian Anda.</p>
                </div>
            </div>
        </div>

        <footer class="bg-white border-t border-slate-100 py-12 mt-20">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-slate-400 font-bold tracking-widest uppercase text-xs">© 2026 CepatLaundry Premium. All
                    Rights Reserved.</p>
            </div>
        </footer>
    </main>
</body>

</html>
