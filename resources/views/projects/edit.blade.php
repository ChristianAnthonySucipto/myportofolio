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
            background: linear-gradient(90deg, #fff 0%, #3b82f6 25%, #8b5cf6 50%, #3b82f6 75%, #fff 100%);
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
                class="group flex items-center gap-3 text-gray-400 hover:text-white transition-all w-fit px-6 py-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20">
                <span class="transform group-hover:-translate-x-1 transition-transform">←</span>
                <span class="font-medium tracking-wide">Back</span>
            </a>
        </div>

        <!-- Animated Title -->
        <div class="mb-12 fade-up" style="animation-delay: 0.2s">
            <h1 class="text-5xl md:text-7xl font-black mb-6 flex items-center gap-6">
                <span
                    class="bg-white p-4 rounded-3xl border border-white/20 text-3xl shadow-[0_0_30px_rgba(255,255,255,0.2)] text-black">✏️</span>
                <span class="animate-shimmer tracking-tighter">Edit Project</span>
            </h1>
            <p class="text-gray-400 text-xl md:text-2xl font-medium ml-2">
                Refine your masterpiece and keep it up to date.
            </p>
        </div>

        <!-- Form Container -->
        <div class="bg-white/5 backdrop-blur-3xl p-10 md:p-16 rounded-[4rem] border border-white/10 shadow-[0_40px_100px_-20px_rgba(0,0,0,0.7)] fade-up"
            style="animation-delay: 0.3s">
            <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-10">
                @csrf
                @method('PUT')

                <div class="space-y-3">
                    <label class="block text-base font-bold text-gray-200 ml-2 tracking-wide">Project Title</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}"
                        placeholder="e.g. My Awesome Portfolio" required
                        class="w-full p-5 rounded-2xl bg-black/40 border border-white/10 text-white focus:border-white/30 focus:ring-8 focus:ring-white/5 transition-all outline-none placeholder:text-gray-600 text-lg">
                </div>

                <div class="space-y-3">
                    <label class="block text-base font-bold text-gray-200 ml-2 tracking-wide">Description</label>
                    <textarea name="description" placeholder="Explain why this project is amazing..." rows="5" required
                        class="w-full p-5 rounded-2xl bg-black/40 border border-white/10 text-white focus:border-white/30 focus:ring-8 focus:ring-white/5 transition-all outline-none placeholder:text-gray-600 text-lg">{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="space-y-3">
                    <label class="block text-base font-bold text-gray-200 ml-2 tracking-wide">Technologies Involved</label>
                    <input type="text" name="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}"
                        placeholder="Laravel, React, Tailwind CSS..." required
                        class="w-full p-5 rounded-2xl bg-black/40 border border-white/10 text-white focus:border-white/30 focus:ring-8 focus:ring-white/5 transition-all outline-none placeholder:text-gray-600 text-lg">
                </div>

                <div class="space-y-6">
                    <label class="block text-base font-bold text-gray-200 ml-2 tracking-wide">Image</label>

                    @if($project->image)
                        <div class="relative group w-fit">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-500">
                            </div>
                            <img src="{{ asset('storage/' . $project->image) }}"
                                class="relative h-32 w-auto rounded-2xl border border-white/20 object-cover">
                            <p class="mt-2 text-xs text-gray-500 text-center uppercase tracking-widest font-bold">Current Image
                            </p>
                        </div>
                    @endif

                    <div class="group relative">
                        <div
                            class="absolute inset-0 bg-white/5 blur-2xl opacity-0 group-hover:opacity-100 transition duration-500 pointer-events-none">
                        </div>
                        <input type="file" name="image"
                            class="relative w-full p-5 rounded-2xl bg-black/40 border border-white/10 text-white file:mr-6 file:py-3 file:px-8 file:rounded-xl file:border-0 file:text-sm file:font-black file:bg-white file:text-black hover:file:bg-gray-200 transition-all cursor-pointer text-lg">
                    </div>
                </div>

                <div class="pt-8 flex flex-col md:flex-row gap-6">
                    <button
                        class="flex-grow bg-white hover:bg-gray-100 text-black font-black py-6 rounded-2xl shadow-[0_20px_50px_-10px_rgba(255,255,255,0.2)] hover:shadow-[0_20px_60px_-10px_rgba(255,255,255,0.4)] hover:scale-[1.01] active:scale-[0.98] transition-all duration-300 text-xl uppercase tracking-[0.2em]">
                        Update Project
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection