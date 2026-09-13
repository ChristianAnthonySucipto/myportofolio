@extends('layouts.app')

@section('content')

    <style>
        .vertical-text {
            writing-mode: vertical-lr;
            transform: rotate(180deg);
        }

        .blob-mask {
            border-radius: 42% 58% 70% 30% / 45% 45% 55% 55%;
            animation: blobMorph 12s ease-in-out infinite alternate;
        }

        .blob-mask-2 {
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: blobMorph2 15s ease-in-out infinite alternate;
        }

        @keyframes blobMorph {
            0% { border-radius: 42% 58% 70% 30% / 45% 45% 55% 55%; }
            50% { border-radius: 70% 30% 50% 50% / 30% 60% 40% 70%; }
            100% { border-radius: 35% 65% 40% 60% / 65% 35% 65% 35%; }
        }

        @keyframes blobMorph2 {
            0% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 40% 60% 70% 30% / 50% 70% 30% 50%; }
            100% { border-radius: 50% 50% 35% 65% / 45% 55% 45% 55%; }
        }

        .card-aesthetic {
            background: #FFFFFF;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 30px -10px rgba(88, 70, 224, 0.06);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-aesthetic:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -12px rgba(88, 70, 224, 0.16);
            border-color: rgba(142, 124, 255, 0.4);
        }

        .card-active-purple {
            background: linear-gradient(135deg, #5846E0 0%, #7663FF 100%);
            color: #FFFFFF;
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px -10px rgba(88, 70, 224, 0.4);
            transition: all 0.35s ease;
        }

        .card-active-purple:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 45px -10px rgba(88, 70, 224, 0.5);
        }

        .pill-btn-purple {
            background: linear-gradient(135deg, #5846E0 0%, #7A67FF 100%);
            color: white;
            border-radius: 99px;
            box-shadow: 0 10px 25px -5px rgba(88, 70, 224, 0.4);
            transition: all 0.3s ease;
        }

        .pill-btn-purple:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 15px 30px -5px rgba(88, 70, 224, 0.55);
        }
    </style>

    <div class="relative space-y-28 pb-20">

        <!-- HERO SECTION -->
        <section id="home" class="relative overflow-hidden" style="min-height: 88vh;">

            <!-- Full-Width Hero Background Subtle Tint -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-purple-50/80 to-transparent"></div>
            </div>

            <div class="relative max-w-7xl mx-auto px-6 h-full flex flex-col md:flex-row items-center" style="min-height: 88vh;">

                <!-- Center Left: Main Headline -->
                <div class="flex-1 space-y-7 text-left z-10 py-16">
                    <div>
                        <span class="text-xl md:text-2xl text-gray-400 font-light tracking-wide block mb-2">Hello,</span>
                        <h1 class="font-extrabold text-gray-900 tracking-tight leading-none">
                            <span class="block text-5xl sm:text-6xl md:text-7xl lg:text-8xl">I Am</span>
                            <span class="block text-5xl sm:text-6xl md:text-7xl lg:text-8xl text-transparent bg-clip-text bg-gradient-to-r from-purple-700 via-indigo-600 to-purple-500 mt-1">Christian</span>
                            <span class="block text-5xl sm:text-6xl md:text-7xl lg:text-8xl text-transparent bg-clip-text bg-gradient-to-r from-purple-700 via-indigo-600 to-purple-500">Anthony</span>
                        </h1>
                    </div>

                    <p class="text-base md:text-lg font-medium text-gray-500 leading-relaxed max-w-sm">
                        Web Developer & Computer Science Student<br>
                        <span class="text-purple-600 font-bold">@ Binus University Malang — B2028</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#contact"
                            class="pill-btn-purple px-8 py-4 font-bold text-sm flex items-center gap-3 active:scale-95">
                            <span>Hubungi Saya</span>
                            <span>⟶</span>
                        </a>
                        <a href="#portfolio"
                            class="px-8 py-4 rounded-full border-2 border-gray-300 hover:border-purple-600 text-gray-600 hover:text-purple-600 font-bold text-sm transition">
                            Lihat Karya
                        </a>
                    </div>
                </div>

                <!-- Right: LARGE OVERFLOWING PORTRAIT PHOTO -->
                <div class="hidden md:flex flex-1 justify-end items-end self-end relative" style="min-height: 88vh;">

                    <!-- Purple Decorative Brush Strokes (Behind Photo) -->
                    <div class="absolute inset-0 pointer-events-none" style="z-index: 0;">

                        <!-- Main large brush stroke - top right area -->
                        <svg class="absolute" style="top: 8%; right: -10px; width: 420px; opacity: 0.55;" viewBox="0 0 420 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 80 C 40 20, 100 10, 180 40 S 320 120, 412 60" stroke="#7C3AED" stroke-width="52" stroke-linecap="round" stroke-linejoin="round" fill="none" opacity="0.18"/>
                            <path d="M20 90 C 60 35, 130 18, 210 50 S 340 125, 410 68" stroke="#5B21B6" stroke-width="28" stroke-linecap="round" fill="none" opacity="0.25"/>
                            <path d="M5 75 C 50 15, 120 5, 195 38 S 330 118, 415 55" stroke="#A78BFA" stroke-width="12" stroke-linecap="round" fill="none" opacity="0.35"/>
                        </svg>

                        <!-- Secondary smaller brushstroke - middle -->
                        <svg class="absolute" style="top: 35%; right: 20px; width: 300px; opacity: 0.45;" viewBox="0 0 300 90" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 45 C 40 10, 90 5, 150 25 S 250 75, 295 40" stroke="#6D28D9" stroke-width="38" stroke-linecap="round" fill="none" opacity="0.15"/>
                            <path d="M10 48 C 48 15, 100 8, 158 28 S 255 72, 292 42" stroke="#8B5CF6" stroke-width="16" stroke-linecap="round" fill="none" opacity="0.3"/>
                            <path d="M3 43 C 38 8, 85 2, 145 22 S 245 70, 294 36" stroke="#C4B5FD" stroke-width="6" stroke-linecap="round" fill="none" opacity="0.5"/>
                        </svg>

                        <!-- Small accent brushstroke - lower right -->
                        <svg class="absolute" style="bottom: 28%; right: 0px; width: 220px; opacity: 0.4;" viewBox="0 0 220 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 35 C 30 8, 80 3, 120 20 S 190 58, 215 32" stroke="#7C3AED" stroke-width="30" stroke-linecap="round" fill="none" opacity="0.15"/>
                            <path d="M8 37 C 35 10, 84 6, 124 22 S 192 56, 213 34" stroke="#A78BFA" stroke-width="14" stroke-linecap="round" fill="none" opacity="0.3"/>
                            <path d="M4 33 C 28 6, 76 2, 116 18 S 188 55, 214 30" stroke="#DDD6FE" stroke-width="5" stroke-linecap="round" fill="none" opacity="0.55"/>
                        </svg>

                        <!-- Tiny top-left splash dot cluster -->
                        <svg class="absolute" style="top: 18%; right: 45%; width: 80px; opacity: 0.45;" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="8" fill="#7C3AED" opacity="0.3"/>
                            <circle cx="50" cy="35" r="5" fill="#A78BFA" opacity="0.4"/>
                            <circle cx="35" cy="60" r="6" fill="#5B21B6" opacity="0.25"/>
                            <circle cx="65" cy="15" r="3" fill="#DDD6FE" opacity="0.6"/>
                            <circle cx="10" cy="55" r="4" fill="#8B5CF6" opacity="0.35"/>
                        </svg>

                    </div>

                    <!-- The actual photo — large, full-portrait, no background -->
                    <img src="{{ asset('images/profile.png') }}"
                        alt="Christian Anthony Sucipto"
                        class="relative hover:scale-[1.02] transition duration-700"
                        style="z-index: 1; height: 92vh; max-height: 850px; width: auto; max-width: 520px; object-fit: cover; object-position: top center; filter: drop-shadow(-8px 0 40px rgba(88,70,224,0.08)) drop-shadow(0 -4px 20px rgba(88,70,224,0.05));">
                </div>

            </div>

        </section>

        <!-- SPECIALIZING IN (SKILLS) SECTION -->
        <section id="skills" class="max-w-6xl mx-auto px-6 text-center space-y-12">
            
            <div class="max-w-xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Specializing In
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Membangun produk digital berkualitas tinggi dengan teknologi modern, antarmuka yang intuitif, dan arsitektur backend yang andal.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                
                <!-- Skill Card 1 (Primary Active Purple) -->
                <div class="card-active-purple p-8 flex flex-col justify-between min-h-[260px]">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-6">
                            💻
                        </div>
                        <h3 class="text-xl font-bold mb-2">Web Development</h3>
                        <p class="text-purple-100 text-xs leading-relaxed">
                            Pengembangan aplikasi web berbasis Laravel, PHP, JavaScript ES6+, dan arsitektur MVC yang responsif & performan.
                        </p>
                    </div>
                    <div class="pt-6 font-bold text-xs flex items-center justify-between">
                        <span>Pelajari Detail</span>
                        <span class="text-base">⟶</span>
                    </div>
                </div>

                <!-- Skill Card 2 (White Aesthetic) -->
                <div class="card-aesthetic p-8 flex flex-col justify-between min-h-[260px]">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mb-6 font-bold">
                            ✨
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">UI / UX Design</h3>
                        <p class="text-gray-500 text-xs leading-relaxed">
                            Merancang antarmuka bersih, estetis, modern, serta mengutamakan kenyamanan pengguna (User-Centric Design).
                        </p>
                    </div>
                    <div class="pt-6 font-bold text-xs text-purple-600 flex items-center justify-between">
                        <span>Pelajari Detail</span>
                        <span class="text-base">⟶</span>
                    </div>
                </div>

                <!-- Skill Card 3 (White Aesthetic) -->
                <div class="card-aesthetic p-8 flex flex-col justify-between min-h-[260px]">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mb-6 font-bold">
                            ⚡
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Backend & Database</h3>
                        <p class="text-gray-500 text-xs leading-relaxed">
                            Pengelolaan database MySQL, integrasi REST API, otentikasi aman, dan manajemen sistem berkinerja tinggi.
                        </p>
                    </div>
                    <div class="pt-6 font-bold text-xs text-purple-600 flex items-center justify-between">
                        <span>Pelajari Detail</span>
                        <span class="text-base">⟶</span>
                    </div>
                </div>

            </div>

        </section>

        <!-- PORTFOLIO (PROJECTS) SECTION -->
        <section id="portfolio" class="max-w-6xl mx-auto px-6 space-y-12">
            
            <div class="text-center max-w-xl mx-auto space-y-3">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Portfolio
                </h2>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Koleksi proyek nyata dan eksplorasi teknologi yang telah berhasil dikembangkan.
                </p>
            </div>

            @auth
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse($projects as $project)
                        <div class="card-aesthetic p-6 flex flex-col justify-between group">
                            <div>
                                @if($project->image)
                                    <div class="overflow-hidden rounded-2xl mb-5 h-48">
                                        <img src="{{ asset('storage/' . $project->image) }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                @else
                                    <div class="mb-5 h-48 bg-gradient-to-tr from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center text-5xl text-white shadow-inner">
                                        🚀
                                    </div>
                                @endif

                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-purple-600 transition mb-2">
                                    {{ $project->title }}
                                </h3>

                                <p class="text-gray-500 text-xs leading-relaxed mb-4">
                                    {{ \Illuminate\Support\Str::limit($project->description, 100, '...') }}
                                </p>

                                <div class="flex flex-wrap gap-1.5 mb-4">
                                    @foreach(explode(',', $project->tech_stack ?? 'Laravel,Tailwind') as $tech)
                                        <span class="text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-100 px-2.5 py-1 rounded-full">
                                            {{ trim($tech) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Action Links -->
                            <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-bold">
                                <a href="{{ route('projects.show', $project->id) }}"
                                    class="text-purple-600 hover:text-purple-800 transition flex items-center gap-1">
                                    View Project ⟶
                                </a>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('projects.edit', $project->id) }}"
                                        class="text-amber-600 hover:underline">
                                        Edit
                                    </a>
                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus proyek ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-500 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-gray-200 p-8 shadow-xs">
                            <p class="text-gray-500 text-sm">Belum ada proyek yang terdaftar.</p>
                            <a href="{{ route('projects.create') }}" class="inline-block mt-4 pill-btn-purple px-6 py-2.5 text-xs font-bold">
                                + Tambah Proyek Pertama
                            </a>
                        </div>
                    @endforelse
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-gray-200/80 shadow-sm p-10 max-w-2xl mx-auto space-y-4">
                    <div class="w-16 h-16 rounded-full bg-purple-50 text-purple-600 text-2xl flex items-center justify-center mx-auto font-bold">
                        🔐
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Akses Portofolio Lengkap</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto leading-relaxed">
                        Silakan login untuk membuka akses lengkap detail proyek, pengelolaan data, dan fitur khusus lainnya.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('login') }}" 
                            class="pill-btn-purple px-8 py-3 font-bold text-xs inline-block">
                            Login Sekarang
                        </a>
                    </div>
                </div>
            @endauth

        </section>

        <!-- ABOUT ME SECTION (BLOB PHOTO + TYPOGRAPHY) -->
        <section id="about" class="max-w-6xl mx-auto px-6 pt-8">
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-12 bg-white/80 backdrop-blur-md p-8 md:p-14 rounded-3xl border border-purple-100/60 shadow-lg">
                
                <!-- Left Organic Blob Image -->
                <div class="flex-1 flex justify-center relative">
                    <div class="w-[260px] h-[260px] sm:w-[320px] sm:h-[320px] bg-gradient-to-br from-indigo-500 to-purple-600 blob-mask-2 absolute -z-10 opacity-80 shadow-xl"></div>
                    <div class="w-[240px] h-[240px] sm:w-[300px] sm:h-[300px] overflow-hidden blob-mask-2 border-4 border-white shadow-xl">
                        <img src="{{ asset('images/profile.png') }}" 
                            alt="Christian Anthony Sucipto"
                            class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Right Description Column -->
                <div class="flex-1 space-y-6 text-left">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                        About me
                    </h2>

                    <p class="text-gray-600 text-sm leading-relaxed">
                        Hello, I'm <span class="font-bold text-purple-700">Christian Anthony Sucipto</span>, a Web Developer & Computer Science Student at Binus University Malang (B2028). 
                        I create efficient, innovative, and user-centered web experiences that balance sleek design with solid backend architecture.
                    </p>

                    <p class="text-gray-500 text-xs leading-relaxed">
                        Saya selalu bersemangat untuk terus mengeksplorasi teknologi web terbaru, membangun solusi aplikasi yang bermanfaat, dan berkolaborasi dalam proyek-proyek kreatif.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="#contact" class="pill-btn-purple px-7 py-3 font-bold text-xs">
                            Hire Me
                        </a>
                        <a href="#portfolio" class="px-7 py-3 rounded-full border border-gray-300 hover:border-purple-600 text-gray-700 hover:text-purple-600 font-bold text-xs transition">
                            View Portfolio
                        </a>
                    </div>
                </div>

            </div>

        </section>

        <!-- BOTTOM CTA CONTACT BANNER -->
        <section id="contact" class="max-w-5xl mx-auto px-6">
            
            <div class="card-active-purple p-8 sm:p-12 text-center space-y-6 relative overflow-hidden">
                <div class="max-w-lg mx-auto space-y-2">
                    <h3 class="text-2xl sm:text-3xl font-extrabold">
                        Have any ideas in your mind?
                    </h3>
                    <p class="text-purple-100 text-xs">
                        Mari berdiskusi dan wujudkan proyek aplikasi web impian kamu bersama.
                    </p>
                </div>

                <div class="max-w-md mx-auto flex items-center bg-white p-2 rounded-full shadow-lg">
                    <input type="text" readonly value="christian.sucipto@binus.ac.id" 
                        class="flex-1 px-4 text-xs font-semibold text-gray-700 bg-transparent focus:outline-none select-all">
                    <button onclick="alert('Email tersalin: christian.sucipto@binus.ac.id')" 
                        class="pill-btn-purple px-6 py-2.5 text-xs font-bold">
                        Say Hello
                    </button>
                </div>
            </div>

        </section>

    </div>

@endsection