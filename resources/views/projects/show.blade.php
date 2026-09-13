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
            background: linear-gradient(90deg, #4C1D95 0%, #3B82F6 30%, #7C3AED 60%, #4C1D95 100%);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 5s linear infinite;
        }

        .fade-up {
            animation: fadeUp 0.8s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="max-w-5xl mx-auto py-12 px-6">
        <!-- Navigation & Title Section -->
        <div class="mb-12">
            <div class="mb-8 fade-up" style="animation-delay: 0.1s">
                <a href="/"
                    class="group flex items-center gap-3 text-purple-700 hover:text-purple-900 font-semibold transition-all w-fit px-6 py-3 rounded-2xl bg-white/80 border border-purple-100 shadow-sm hover:shadow-md hover:bg-white">
                    <span class="transform group-hover:-translate-x-1 transition-transform">←</span>
                    <span class="font-semibold">Kembali ke Beranda</span>
                </a>
            </div>

            <div class="fade-up" style="animation-delay: 0.2s">
                <h1 class="text-4xl sm:text-6xl font-extrabold mb-6 animate-shimmer tracking-tight">
                    {{ $project->title }}
                </h1>
                <div class="flex flex-wrap gap-3 mb-4">
                    @foreach(explode(',', $project->tech_stack) as $tech)
                        <span
                            class="px-5 py-2 rounded-xl bg-purple-100/80 border border-purple-200 text-purple-800 font-bold text-xs sm:text-sm tracking-wide uppercase shadow-xs">
                            {{ trim($tech) }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Visual Component -->
            <div class="lg:col-span-12 fade-up" style="animation-delay: 0.3s">
                <div class="relative group rounded-3xl overflow-hidden border border-purple-100 shadow-xl bg-white">
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}"
                            class="w-full h-auto object-cover max-h-[600px] transform group-hover:scale-[1.01] transition-transform duration-700">
                    @else
                        <div class="w-full h-[350px] bg-gradient-to-br from-purple-600 via-indigo-600 to-purple-800 flex items-center justify-center text-white text-2xl font-bold">
                            {{ $project->title }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description Card -->
            <div class="lg:col-span-8 fade-up" style="animation-delay: 0.4s">
                <div
                    class="bg-white/90 backdrop-blur-xl p-8 sm:p-12 rounded-3xl border border-purple-100/80 shadow-lg">
                    <h3 class="text-2xl font-extrabold mb-6 text-gray-900 border-l-4 border-purple-600 pl-4">Project Overview</h3>
                    <p class="text-gray-700 text-lg leading-relaxed font-medium whitespace-pre-line">
                        {{ $project->description }}
                    </p>
                </div>
            </div>

            <!-- Action Card -->
            <div class="lg:col-span-4 fade-up" style="animation-delay: 0.5s">
                <div
                    class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl border border-purple-100/80 shadow-lg flex flex-col justify-between space-y-6">
                    <div>
                        <h3 class="text-xl font-bold mb-3 text-gray-900">Kelola Proyek</h3>
                        <p class="text-gray-600 text-sm">Perbarui konten atau hapus proyek ini dari portofolio Anda.</p>
                    </div>

                    <div class="space-y-3">
                        <a href="{{ route('projects.edit', $project->id) }}"
                            class="flex items-center justify-center gap-2 w-full bg-purple-600 text-white font-bold py-4 rounded-xl hover:bg-purple-700 transition-all duration-300 shadow-md hover:scale-[1.01]">
                            ✏️ Edit Proyek
                        </a>

                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button
                                class="flex items-center justify-center gap-2 w-full bg-red-50 text-red-600 border border-red-200 font-bold py-4 rounded-xl hover:bg-red-600 hover:text-white transition-all duration-300">
                                🗑️ Hapus Proyek
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection