<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Praktikum Web - M. Abdil Nazmi</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                        },
                        animation: {
                            'blob': 'blob 7s infinite',
                            'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        },
                        keyframes: {
                            blob: {
                                '0%': { transform: 'translate(0px, 0px) scale(1)' },
                                '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                                '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                                '100%': { transform: 'translate(0px, 0px) scale(1)' },
                            },
                            fadeInUp: {
                                '0%': { opacity: '0', transform: 'translateY(20px)' },
                                '100%': { opacity: '1', transform: 'translateY(0)' },
                            }
                        }
                    }
                }
            }
        </script>
        <style>
            .glass-card {
                background: rgba(30, 41, 59, 0.45);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }
            .glass-card:hover {
                background: rgba(30, 41, 59, 0.7);
                border-color: rgba(244, 63, 94, 0.4);
            }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-200 selection:bg-rose-500 selection:text-white overflow-x-hidden">
        
        <!-- Efek Cahaya Background -->
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-[-10%] left-[20%] w-96 h-96 bg-rose-600/20 rounded-full mix-blend-screen filter blur-3xl animate-blob"></div>
            <div class="absolute top-[20%] right-[15%] w-96 h-96 bg-indigo-600/20 rounded-full mix-blend-screen filter blur-3xl animate-blob" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-[-10%] left-[35%] w-96 h-96 bg-cyan-600/15 rounded-full mix-blend-screen filter blur-3xl animate-blob" style="animation-delay: 4s;"></div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        </div>

        <div class="relative min-h-screen w-full flex flex-col justify-between items-center">
            
            <!-- Top Navigation -->
            <header class="w-full max-w-6xl mx-auto px-6 py-6 flex justify-between items-center z-10">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-rose-500/10 border border-rose-500/20">
                        <svg viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-6 w-auto">
                            <path d="M61.8548 14.6253C61.8778 14.7102 61.8895 14.7978 61.8897 14.8858V28.5615C61.8898 28.737 61.8434 28.9095 61.7554 29.0614C61.6675 29.2132 61.5409 29.3392 61.3887 29.4265L49.9104 36.0351V49.1337C49.9104 49.4902 49.7209 49.8192 49.4118 49.9987L25.4519 63.7916C25.3971 63.8227 25.3372 63.8427 25.2774 63.8639C25.255 63.8714 25.2338 63.8851 25.2101 63.8913C25.0426 63.9354 24.8666 63.9354 24.6991 63.8913C24.6716 63.8838 24.6467 63.8689 24.6205 63.8589C24.5657 63.8389 24.5084 63.8215 24.456 63.7916L0.501061 49.9987C0.348882 49.9113 0.222437 49.7853 0.134469 49.6334C0.0465019 49.4816 0.000120578 49.3092 0 49.1337L0 8.10652C0 8.01678 0.0124642 7.92953 0.0348998 7.84477C0.0423783 7.8161 0.0598282 7.78993 0.0697995 7.76126C0.0884958 7.70891 0.105946 7.65531 0.133367 7.6067C0.152063 7.5743 0.179485 7.54812 0.20192 7.51821C0.230588 7.47832 0.256763 7.43719 0.290416 7.40229C0.319084 7.37362 0.356476 7.35243 0.388883 7.32751C0.425029 7.29759 0.457436 7.26518 0.498568 7.2415L12.4779 0.345059C12.6296 0.257786 12.8015 0.211853 12.9765 0.211853C13.1515 0.211853 13.3234 0.257786 13.475 0.345059L25.4531 7.2415H25.4556C25.4955 7.26643 25.5292 7.29759 25.5653 7.32626C25.5977 7.35119 25.6339 7.37362 25.6625 7.40104C25.6974 7.43719 25.7224 7.47832 25.7523 7.51821C25.7735 7.54812 25.8021 7.5743 25.8196 7.6067C25.8483 7.65656 25.8645 7.70891 25.8844 7.76126C25.8944 7.78993 25.9118 7.8161 25.9193 7.84602C25.9423 7.93096 25.954 8.01853 25.9542 8.10652V33.7317L35.9355 27.9844V14.8846C35.9355 14.7973 35.948 14.7088 35.9704 14.6253C35.9792 14.5954 35.9954 14.5692 36.0053 14.5405C36.0253 14.4882 36.0427 14.4346 36.0702 14.386C36.0888 14.3536 36.1163 14.3274 36.1375 14.2975C36.1674 14.2576 36.1923 14.2165 36.2272 14.1816C36.2559 14.1529 36.292 14.1317 36.3244 14.1068C36.3618 14.0769 36.3942 14.0445 36.4341 14.0208L48.4147 7.12434C48.5663 7.03694 48.7383 6.99094 48.9133 6.99094C49.0883 6.99094 49.2602 7.03694 49.4118 7.12434L61.3899 14.0208C61.4323 14.0457 61.4647 14.0769 61.5021 14.1055C61.5333 14.1305 61.5694 14.1529 61.5981 14.1803C61.633 14.2165 61.6579 14.2576 61.6878 14.2975C61.7103 14.3274 61.7377 14.3536 61.7551 14.386C61.7838 14.4346 61.8 14.4882 61.8199 14.5405C61.8312 14.5692 61.8474 14.5954 61.8548 14.6253ZM59.893 27.9844V16.6121L55.7013 19.0252L49.9104 22.3593V33.7317L59.8942 27.9844H59.893ZM47.9149 48.5566V37.1768L42.2187 40.4299L25.953 49.7133V61.2003L47.9149 48.5566ZM1.99677 9.83281V48.5566L23.9562 61.199V49.7145L12.4841 43.2219L12.4804 43.2194L12.4754 43.2169C12.4368 43.1945 12.4044 43.1621 12.3682 43.1347C12.3371 43.1097 12.3009 43.0898 12.2735 43.0624L12.271 43.0586C12.2386 43.0275 12.2162 42.9888 12.1887 42.9539C12.1638 42.9203 12.1339 42.8916 12.114 42.8567L12.1127 42.853C12.0903 42.8156 12.0766 42.7707 12.0604 42.7283C12.0442 42.6909 12.023 42.656 12.013 42.6161C12.0005 42.5688 11.998 42.5177 11.9931 42.4691C11.9881 42.4317 11.9781 42.3943 11.9781 42.3569V15.5801L6.18848 12.2446L1.99677 9.83281ZM12.9777 2.36177L2.99764 8.10652L12.9752 13.8513L22.9541 8.10527L12.9752 2.36177H12.9777ZM18.1678 38.2138L23.9574 34.8809V9.83281L19.7657 12.2459L13.9749 15.5801V40.6281L18.1678 38.2138ZM48.9133 9.14105L38.9344 14.8858L48.9133 20.6305L58.8909 14.8846L48.9133 9.14105ZM47.9149 22.3593L42.124 19.0252L37.9323 16.6121V27.9844L43.7219 31.3174L47.9149 33.7317V22.3593ZM24.9533 47.987L39.59 39.631L46.9065 35.4555L36.9352 29.7145L25.4544 36.3242L14.9907 42.3482L24.9533 47.987Z" fill="#F43F5E"/>
                        </svg>
                    </div>
                    <span class="font-bold tracking-wider text-sm uppercase text-slate-300">Praktikum Pemrograman Web</span>
                </div>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/home') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-rose-600 hover:bg-rose-500 text-white transition shadow-lg shadow-rose-500/25">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-white/10 hover:bg-white/15 text-white border border-white/10 transition">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <!-- Main Content (Center Aligned) -->
            <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-8 flex flex-col items-center justify-center">
                
                <!-- HERO SECTION -->
                <div class="text-center max-w-3xl mx-auto my-6 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs font-semibold tracking-wide uppercase mb-6">
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                        Tugas Praktikum Web
                    </div>

                    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-200 to-rose-400 pb-2">
                        M. ABDIL NAZMI
                    </h1>

                    <p class="mt-4 text-base sm:text-lg text-slate-400 font-medium">
                        NPM / NIM: <span class="text-slate-200 font-semibold">2310010382</span> &bull; Teknik Informatika
                    </p>
                </div>

                <!-- Grid Menu Laravel -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                    
                    <!-- Card 1 -->
                    <a href="https://laravel.com/docs" target="_blank" class="glass-card group p-6 rounded-2xl transition-all duration-300 hover:-translate-y-1 flex items-start justify-between gap-4">
                        <div class="flex gap-4">
                            <div class="h-12 w-12 shrink-0 bg-rose-500/10 border border-rose-500/20 flex items-center justify-center rounded-xl group-hover:bg-rose-500/20 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-rose-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-white group-hover:text-rose-400 transition">Documentation</h2>
                                <p class="mt-2 text-slate-400 text-sm leading-relaxed">
                                    Dokumentasi resmi Laravel yang mencakup seluruh aspek framework dari dasar hingga tingkat lanjut.
                                </p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" class="w-5 h-5 shrink-0 stroke-slate-500 group-hover:stroke-rose-400 group-hover:translate-x-1 transition">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                        </svg>
                    </a>

                    <!-- Card 2 -->
                    <a href="https://laracasts.com" target="_blank" class="glass-card group p-6 rounded-2xl transition-all duration-300 hover:-translate-y-1 flex items-start justify-between gap-4">
                        <div class="flex gap-4">
                            <div class="h-12 w-12 shrink-0 bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center rounded-xl group-hover:bg-indigo-500/20 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-indigo-400">
                                    <path stroke-linecap="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-white group-hover:text-indigo-400 transition">Laracasts</h2>
                                <p class="mt-2 text-slate-400 text-sm leading-relaxed">
                                    Ribuan video tutorial pengembangan Laravel, PHP, dan JavaScript untuk meningkatkan skill coding.
                                </p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" class="w-5 h-5 shrink-0 stroke-slate-500 group-hover:stroke-indigo-400 group-hover:translate-x-1 transition">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                        </svg>
                    </a>

                    <!-- Card 3 -->
                    <a href="https://laravel-news.com" target="_blank" class="glass-card group p-6 rounded-2xl transition-all duration-300 hover:-translate-y-1 flex items-start justify-between gap-4">
                        <div class="flex gap-4">
                            <div class="h-12 w-12 shrink-0 bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center rounded-xl group-hover:bg-cyan-500/20 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-cyan-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-white group-hover:text-cyan-400 transition">Laravel News</h2>
                                <p class="mt-2 text-slate-400 text-sm leading-relaxed">
                                    Portal komunitas dan berita terbaru seputar ekosistem Laravel, rilis package baru, dan artikel teknis.
                                </p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" class="w-5 h-5 shrink-0 stroke-slate-500 group-hover:stroke-cyan-400 group-hover:translate-x-1 transition">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75" />
                        </svg>
                    </a>

                    <!-- Card 4 -->
                    <div class="glass-card group p-6 rounded-2xl transition-all duration-300 hover:-translate-y-1 flex items-start gap-4">
                        <div class="h-12 w-12 shrink-0 bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center rounded-xl group-hover:bg-emerald-500/20 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-6 h-6 stroke-emerald-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19l.319 1.913A6 6 0 008.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 002.288-4.042 1.087 1.087 0 00-.358-1.099l-1.33-1.108c-.251-.21-.582-.299-.905-.245l-1.17.195a1.125 1.125 0 01-.98-.314l-.295-.295a1.125 1.125 0 010-1.591l.13-.132a1.125 1.125 0 011.3-.21l.603.302a.809.809 0 001.086-1.086L14.25 7.5l1.256-.837a4.5 4.5 0 001.528-1.732l.146-.292M6.115 5.19A9 9 0 1017.18 4.64M6.115 5.19A8.965 8.965 0 0112 3c1.929 0 3.716.607 5.18 1.64" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-white group-hover:text-emerald-400 transition">Vibrant Ecosystem</h2>
                            <p class="mt-2 text-slate-400 text-sm leading-relaxed">
                                Dukungan library seperti <a href="https://forge.laravel.com" class="text-slate-200 underline decoration-rose-500/50 hover:text-rose-400">Forge</a>, <a href="https://nova.laravel.com" class="text-slate-200 underline decoration-rose-500/50 hover:text-rose-400">Nova</a>, <a href="https://laravel.com/docs/sanctum" class="text-slate-200 underline decoration-rose-500/50 hover:text-rose-400">Sanctum</a>, dan <a href="https://laravel.com/docs/telescope" class="text-slate-200 underline decoration-rose-500/50 hover:text-rose-400">Telescope</a> untuk mempercepat pengembangan aplikasi.
                            </p>
                        </div>
                    </div>

                </div>
            </main>

            <!-- Footer -->
            <footer class="w-full max-w-6xl mx-auto px-6 py-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex items-center gap-4">
                    <a href="https://github.com/sponsors/taylorotwell" class="inline-flex items-center gap-1.5 hover:text-rose-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-4 h-4 stroke-rose-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                        Sponsor Laravel
                    </a>
                </div>

                <div>
                    Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                </div>
            </footer>
        </div>
    </body>
</html>