@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto py-12 px-6">
        <div class="bg-white/90 backdrop-blur-xl p-8 sm:p-12 rounded-3xl border border-purple-100/80 shadow-xl">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-6 flex items-center gap-3">
                <span>➕</span> Tambah Kelebihan / Skill
            </h2>

            <form action="{{ route('skills.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-800">Nama Skill</label>
                    <input type="text" name="name" placeholder="Misal: Laravel, React, Tailwind CSS" required
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-900 focus:bg-white focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all outline-none">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-800">Tingkat Keahlian (1 - 100%)</label>
                    <input type="number" name="level" min="1" max="100" placeholder="85" required
                        class="w-full p-4 rounded-xl bg-gray-50 border border-purple-200 text-gray-900 focus:bg-white focus:border-purple-600 focus:ring-4 focus:ring-purple-100 transition-all outline-none">
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-8 py-3.5 rounded-xl shadow-md hover:scale-[1.02] transition">
                        Simpan Skill
                    </button>
                    <a href="{{ route('home') }}" class="px-6 py-3.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
