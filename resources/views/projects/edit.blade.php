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

    <div class="max-w-4xl mx-auto py-12 px-6">
        <!-- Back Button -->
        <div class="mb-10 fade-up" style="animation-delay: 0.1s">
            <a href="{{ route('home') }}"
                class="group flex items-center gap-3 text-purple-700 hover:text-purple-900 font-semibold transition-all w-fit px-6 py-3 rounded-2xl bg-white/80 border border-purple-100 shadow-sm hover:shadow-md hover:bg-white">
                <span class="transform group-hover:-translate-x-1 transition-transform">←</span>
                <span class="font-semibold tracking-wide">Kembali</span>
            </a>
        </div>

        <!-- Animated Title -->
        <div class="mb-10 fade-up" style="animation-delay: 0.2s">
            <h1 class="text-4xl sm:text-6xl font-black mb-4 flex items-center gap-4">
                <span class="bg-white p-3 rounded-2xl border border-purple-100 shadow-md text-2xl">✏️</span>
                <span class="animate-shimmer tracking-tight">Edit Proyek</span>
            </h1>
            <p class="text-gray-600 text-lg font-medium ml-1">
                Perbarui informasi karya Anda agar selalu up to date.
            </p>
        </div>

        <!-- Form Container -->
        <div class="bg-white/90 backdrop-blur-xl p-8 md:p-14 rounded-3xl border border-purple-100/80 shadow-xl fade-up"
            style="animation-delay: 0.3s">
            <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="block text-base font-bold text-gray-800 tracking-wide">Judul Proyek</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}"
                        placeholder="Contoh: My Awesome Portfolio" required
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-900 focus:bg-white focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all outline-none placeholder:text-gray-400 text-base">
                </div>

                <div class="space-y-2">
                    <label class="block text-base font-bold text-gray-800 tracking-wide">Deskripsi</label>
                    <textarea name="description" placeholder="Jelaskan detail proyek ini..." rows="5" required
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-900 focus:bg-white focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all outline-none placeholder:text-gray-400 text-base">{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-base font-bold text-gray-800 tracking-wide">Teknologi yang Digunakan (Tech Stack)</label>
                    <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}"
                        placeholder="Laravel, React, Tailwind CSS..." required
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-900 focus:bg-white focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all outline-none placeholder:text-gray-400 text-base">
                </div>

                <div class="space-y-4">
                    <label class="block text-base font-bold text-gray-800 tracking-wide">Gambar Proyek</label>

                    @if($project->image)
                        <div class="relative group w-fit">
                            <img src="{{ asset('storage/' . $project->image) }}"
                                class="h-36 w-auto rounded-xl border border-purple-200 object-cover shadow-sm">
                            <p class="mt-2 text-xs text-gray-500 font-bold uppercase tracking-wider">Gambar Saat Ini</p>
                        </div>
                    @endif

                    <input type="file" name="image"
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-700 file:mr-4 file:py-2 file:px-6 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-purple-600 file:text-white hover:file:bg-purple-700 transition-all cursor-pointer">
                </div>

                <div class="pt-4 flex flex-col md:flex-row gap-4">
                    <button
                        class="flex-grow bg-purple-600 hover:bg-purple-700 text-white font-bold py-5 rounded-2xl shadow-lg hover:shadow-xl hover:scale-[1.005] active:scale-[0.99] transition-all duration-300 text-lg uppercase tracking-wider">
                        Perbarui Proyek
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection