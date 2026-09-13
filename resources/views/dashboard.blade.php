<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight">
            {{ __('Dashboard Admin Portfolio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 sm:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold rounded-2xl shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Manage Projects -->
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-8 border border-purple-100/80 shadow-lg flex flex-col justify-between space-y-6">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-2xl mb-4 font-bold">
                            🚀
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Kelola Proyek</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Tambahkan hasil karya, aplikasi, atau portofolio terbaru Anda ke halaman depan agar dapat dilihat oleh publik.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('projects.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl shadow-md transition hover:scale-[1.02]">
                            ➕ Tambah Proyek Baru
                        </a>
                    </div>
                </div>

                <!-- Manage Skills -->
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl p-8 border border-purple-100/80 shadow-lg flex flex-col justify-between space-y-6">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl mb-4 font-bold">
                            ⚡
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Kelola Kelebihan / Skill</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Tambahkan keahlian teknis, tools, atau kelebihan utama yang Anda miliki.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('skills.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-md transition hover:scale-[1.02]">
                            ➕ Tambah Kelebihan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>