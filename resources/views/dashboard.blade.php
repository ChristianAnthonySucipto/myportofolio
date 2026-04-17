<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Admin Portfolio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-500/20 border border-emerald-500 text-emerald-400 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-800 overflow-hidden shadow-sm rounded-xl p-6 border border-gray-700">
                    <h3 class="text-xl font-bold text-white mb-2">Kelola Proyek</h3>
                    <p class="text-gray-400 mb-4">Tambahkan hasil karya atau portofolio terbaru Anda ke halaman depan.
                    </p>
                    <a href="{{ route('projects.create') }}"
                        class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg transition">
                        + Tambah Proyek Baru
                    </a>
                </div>

                <div class="bg-gray-800 overflow-hidden shadow-sm rounded-xl p-6 border border-gray-700">
                    <h3 class="text-xl font-bold text-white mb-2">Kelola Kelebihan / Skill</h3>
                    <p class="text-gray-400 mb-4">Tambahkan keahlian teknis atau soft skill yang Anda miliki.</p>
                    <a href="{{ route('skills.create') }}"
                        class="inline-block px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg transition">
                        + Tambah Kelebihan
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>