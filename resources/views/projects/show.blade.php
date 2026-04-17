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

    <div class="max-w-5xl mx-auto py-12 px-6">
        <!-- Navigation & Title Section -->
        <div class="mb-12">
            <div class="mb-8 fade-up" style="animation-delay: 0.1s">
                <a href="/"
                    class="group flex items-center gap-3 text-gray-400 hover:text-white transition-all w-fit px-6 py-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20">
                    <span class="transform group-hover:-translate-x-1 transition-transform">←</span>
                    <span class="font-medium">Back to Projects</span>
                </a>
            </div>

            <div class="fade-up" style="animation-delay: 0.2s">
                <h1 class="text-5xl md:text-7xl font-black mb-6 animate-shimmer tracking-tighter">
                    {{ $project->title }}
                </h1>
                <div class="flex flex-wrap gap-4 mb-4">
                    @foreach(explode(',', $project->tech_stack) as $tech)
                        <span
                            class="px-5 py-2 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-400 font-bold text-sm tracking-wide uppercase shadow-[0_0_15px_rgba(59,130,246,0.1)]">
                            {{ trim($tech) }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Visual Component -->
            <div class="lg:col-span-12 fade-up" style="animation-delay: 0.3s">
                <div class="relative group rounded-[3rem] overflow-hidden border border-white/10 shadow-2xl">
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}"
                            class="w-full h-auto object-cover max-h-[600px] transform group-hover:scale-[1.02] transition-transform duration-1000">
                    @else
                        <div class="w-full h-[400px] bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-600"></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60">
                    </div>
                </div>
            </div>

            <!-- Description Card -->
            <div class="lg:col-span-8 fade-up" style="animation-delay: 0.4s">
                <div
                    class="bg-white/5 backdrop-blur-3xl p-10 md:p-14 rounded-[3.5rem] border border-white/10 shadow-2xl">
                    <h3 class="text-lg font-bold mb-6 text-white border-l-4 border-blue-500 pl-6">Project Overview</h3>
                    <p class="text-gray-300 text-xl leading-relaxed font-medium">
                        {{ $project->description }}
                    </p>
                </div>
            </div>

            <!-- Action Card -->
            <div class="lg:col-span-4 fade-up" style="animation-delay: 0.5s">
                <div
                    class="bg-white/5 backdrop-blur-2xl p-10 rounded-[3.5rem] border border-white/10 shadow-2xl flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold mb-6 text-white">Manage Project</h3>
                        <p class="text-gray-400 mb-8 text-sm">Update content or remove this project from
                            your portfolio.</p>
                    </div>

                    <div class="space-y-4">
                        <a href="{{ route('projects.edit', $project->id) }}"
                            class="flex items-center justify-center gap-3 w-full bg-white text-black font-black py-5 rounded-2xl hover:bg-gray-200 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                            <span></span> Edit
                        </a>

                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this project?')" class="w-full">
                            @csrf
                            @method('DELETE')
                            <button
                                class="flex items-center justify-center gap-3 w-full bg-red-500/10 text-red-400 border border-red-500/20 font-bold py-5 rounded-2xl hover:bg-red-500 hover:text-white transition-all duration-300">
                                <span></span> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection