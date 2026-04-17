@extends('layouts.app')

@section('content')

    <style>
        @keyframes shimmer {
            0% {
                background-position: -200% center;
            }

            100% {
                background-position: 200% center;
            }
        }

        .animate-shimmer {
            background: linear-gradient(90deg, #fff 0%, #60a5fa 25%, #a855f7 50%, #60a5fa 75%, #fff 100%);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 6s linear infinite;
        }

        @keyframes pulse-soft {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.15;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.35;
            }
        }

        .animate-pulse-soft {
            animation: pulse-soft 4s ease-in-out infinite;
        }

        @keyframes splashMorph {

            0%,
            100% {
                border-radius: 42% 58% 70% 30% / 45% 45% 55% 55%;
            }

            25% {
                border-radius: 73% 27% 23% 77% / 44% 56% 44% 56%;
            }

            50% {
                border-radius: 50% 50% 34% 66% / 56% 68% 32% 44%;
            }

            75% {
                border-radius: 33% 67% 58% 42% / 63% 30% 70% 37%;
            }
        }

        .splash-frame {
            animation: splashMorph 8s ease-in-out infinite transform;
            animation: splashMorph 8s ease-in-out infinite;
            will-change: border-radius;
        }

        @keyframes lineFlow {
            0% {
                background-position: 0% 0%;
            }

            50% {
                background-position: 0% 100%;
            }

            100% {
                background-position: 0% 0%;
            }
        }

        .animate-line-flow {
            background-size: 100% 300%;
            animation: lineFlow 4s ease-in-out infinite;
        }

        .page-curl {
            position: relative;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            will-change: transform, clip-path;
        }

        .page-curl::after {
            content: "";
            position: absolute;
            bottom: 0;
            right: 0;
            width: 0;
            height: 0;
            background: linear-gradient(225deg,
                    rgba(255, 255, 255, 0.2) 0%,
                    rgba(255, 255, 255, 0.3) 45%,
                    rgba(255, 255, 255, 0.5) 50%,
                    rgba(0, 0, 0, 0.3) 55%,
                    transparent 100%);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            pointer-events: none;
            z-index: 10;
            border-bottom-right-radius: inherit;
            will-change: width, height, box-shadow;
        }

        .page-curl:hover {
            transform: translateY(-5px) scale(1.005);
            clip-path: polygon(0 0, 100% 0, 100% calc(100% - 60px), calc(100% - 60px) 100%, 0 100%);
        }

        .page-curl:hover::after {
            width: 60px;
            height: 60px;
            box-shadow:
                -4px -4px 12px rgba(0, 0, 0, 0.4),
                -8px -8px 25px rgba(0, 0, 0, 0.2);
        }
    </style>

    <div class="relative overflow-hidden">

        <div class="main-content">
            <!-- Content will use the global aurora background from app.blade.php -->
        </div>

        <!-- Identity Section (Aligned with About Me) -->
        <div class="mb-16 max-w-4xl mx-auto">
            <div class="relative group">
                <!-- Background Glow Effect for the whole section -->
                <div
                    class="absolute -inset-2 bg-gradient-to-r from-blue-600 to-purple-600 rounded-[3rem] blur-2xl opacity-20 group-hover:opacity-50 transition duration-1000 group-hover:duration-500">
                </div>

                <div
                    class="relative flex items-center gap-8 md:gap-14 bg-white/5 backdrop-blur-2xl px-10 py-12 rounded-[3.5rem] border border-white/10 shadow-2xl transition-all duration-500 group-hover:bg-white/10 group-hover:border-white/20">

                    <div class="relative">
                        <!-- Extra splash background layers -->
                        <div class="absolute -inset-4 bg-blue-500/20 blur-xl splash-frame"
                            style="animation-duration: 12s; opacity: 0.6;">
                        </div>
                        <div class="absolute -inset-2 bg-gradient-to-r from-blue-500 to-purple-600 blur splash-frame"
                            style="animation-duration: 10s; opacity: 0.8;">
                        </div>

                        <img src="{{ asset('images/profile.jpeg') }}"
                            class="relative w-32 h-32 md:w-52 md:h-52 object-cover border-4 border-white/20 shadow-2xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3 splash-frame">
                    </div>

                    <div class="text-left">
                        <div class="relative inline-block mb-6">
                            <!-- Creative Name Box Layered Glow -->
                            <div
                                class="absolute -inset-x-8 -inset-y-4 bg-gradient-to-r from-blue-600/30 via-purple-600/30 to-blue-600/30 blur-2xl rounded-2xl animate-pulse-soft">
                            </div>



                            <!-- Left Accent Border with Animation -->
                            <div
                                class="absolute -left-4 top-0 bottom-0 w-2 bg-gradient-to-b from-blue-500 via-purple-500 to-blue-500 rounded-full shadow-[0_0_15px_rgba(168,85,247,0.5)] animate-line-flow">
                            </div>

                            <h1 class="relative text-4xl md:text-6xl font-black animate-shimmer tracking-tighter">
                                Christian Anthony Sucipto
                            </h1>
                        </div>
                        <div class="flex items-center gap-4">
                            <span
                                class="h-1.5 w-16 bg-gradient-to-r from-blue-400 to-transparent rounded-full shadow-[0_0_10px_rgba(59,130,246,0.5)]"></span>
                            <p class="text-blue-400 font-black text-xl md:text-xl tracking-[0.25em] uppercase">
                                Web Developer
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Me Section -->
        <div class="mb-20 max-w-4xl mx-auto">
            <div class="bg-white/5 backdrop-blur-md p-10 rounded-3xl border border-white/10 shadow-xl page-curl">
                <h2 class="text-3xl mb-8 font-bold text-center text-white flex items-center justify-center gap-3">
                    <span class="text-3xl"></span> About Me
                </h2>
                <p class="text-gray-300 leading-relaxed text-center text-lg">
                    Halo! Saya adalah seorang <span class="text-blue-400 font-semibold">mahasiswa B2028 jurusan Computer
                        Science di Binus
                        University Malang</span> yang memiliki semangat tinggi dalam pengembangan website.
                    Saya memiliki kemampuan dalam membangun aplikasi web modern yang responsif dan fungsional.
                    Saya selalu bersemangat untuk mempelajari teknologi baru dan menerapkannya dalam proyek-proyek kreatif.
                </p>
            </div>
        </div>

        @auth
            <h2 class="text-3xl mb-8 font-bold text-center text-white flex items-center justify-center gap-3">
                <span></span> My Projects
            </h2>
        @else
            <div class="text-center py-20 bg-white/5 rounded-3xl border border-dashed border-white/20">
                <h2 class="text-2xl font-semibold mb-4 text-gray-400 italic">🔐 Informasi Terbatas</h2>
                <p class="text-gray-500">Silakan login untuk melihat detail proyek dan informasi lainnya.</p>
                <div class="mt-6">
                    <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Login di sini</a>
                </div>
            </div>
        @endauth

        @auth
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div
                        class="bg-white/5 backdrop-blur-lg p-5 rounded-2xl border border-white/10 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition duration-300 group flex flex-col">

                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}"
                                class="mb-4 h-44 w-full object-cover rounded-xl group-hover:scale-105 transition duration-300">
                        @else
                            <div class="mb-4 h-44 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl"></div>
                        @endif

                        <div class="flex-grow">
                            <h3 class="text-xl font-bold mb-2 group-hover:text-blue-400 transition">
                                {{ $project->title }}
                            </h3>

                            <p class="text-gray-400 text-sm mb-3">
                                {{ \Illuminate\Support\Str::limit($project->description, 100, '...') }}
                            </p>

                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(explode(',', $project->tech_stack) as $tech)
                                    <span class="text-xs bg-blue-500/20 text-blue-300 px-2 py-1 rounded-full">
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Centered Action Buttons -->
                        <div class="flex justify-center items-center gap-6 pt-4 border-t border-white/10">
                            <a href="{{ route('projects.show', $project->id) }}"
                                class="text-blue-400 hover:text-blue-300 transition flex items-center gap-1 text-sm font-medium">
                                View
                            </a>

                            <a href="{{ route('projects.edit', $project->id) }}"
                                class="text-yellow-400 hover:text-yellow-300 transition flex items-center gap-1 text-sm font-medium">
                                Edit
                            </a>

                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                onsubmit="return confirm('Yakin mau hapus project ini?')" class="flex items-center">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="text-red-400 hover:text-red-300 transition flex items-center gap-1 text-sm font-medium">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endauth

    </div>

@endsection