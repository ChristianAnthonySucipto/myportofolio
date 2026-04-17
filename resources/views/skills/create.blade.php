@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto">
        <h2 class="text-2xl mb-6 font-semibold">➕ Tambah Kelebihan / Skill</h2>

        <form action="{{ route('skills.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Nama Skill</label>
                <input type="text" name="name" placeholder="Misal: Laravel, React, Photoshop" required
                    class="w-full p-3 rounded bg-gray-800 border border-gray-600 text-white">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tingkat Keahlian (1-100%)</label>
                <input type="number" name="level" min="1" max="100" placeholder="85" required
                    class="w-full p-3 rounded bg-gray-800 border border-gray-600 text-white">
            </div>

            <div class="flex gap-4">
                <button class="bg-gradient-to-r from-emerald-500 to-teal-500 px-6 py-2 rounded-xl hover:scale-105 transition">
                    Simpan Skill
                </button>
                <a href="{{ route('home') }}" class="px-6 py-2 rounded-xl bg-gray-700 hover:bg-gray-600 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
