<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Christian Anthony Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9FE;
            color: #2D3748;
        }

        .bg-blob {
            position: fixed;
            filter: blur(90px);
            opacity: 0.4;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
        }

        .pill-btn-purple {
            background: linear-gradient(135deg, #5846E0 0%, #7A67FF 100%);
            color: white;
            border-radius: 99px;
            box-shadow: 0 10px 25px -5px rgba(88, 70, 224, 0.35);
            transition: all 0.3s ease;
        }

        .pill-btn-purple:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 15px 30px -5px rgba(88, 70, 224, 0.5);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Background Blobs -->
    <div class="bg-blob w-[50vw] h-[50vw] -top-20 -left-20 bg-purple-400"></div>
    <div class="bg-blob w-[50vw] h-[50vw] -bottom-20 -right-20 bg-indigo-400"></div>

    <div class="w-full max-w-md bg-white/90 backdrop-blur-md p-8 sm:p-10 rounded-3xl border border-purple-100 shadow-2xl space-y-6">
        
        <div class="text-center space-y-2">
            <a href="/" class="text-xs font-bold text-purple-600 hover:underline inline-flex items-center gap-1 mb-2">
                ← Kembali ke Utama
            </a>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Buat Akun Baru
            </h2>
            <p class="text-xs text-gray-500">Daftarkan akun untuk mulai mengelola proyek</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-4 rounded-2xl space-y-1 font-medium">
                @foreach ($errors->all() as $error)
                    <p class="flex items-center gap-2">
                        <span>⚠️</span> {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Nama Lengkap"
                    class="w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs font-medium focus:bg-white focus:border-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                    placeholder="Username"
                    class="w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs font-medium focus:bg-white focus:border-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs font-medium focus:bg-white focus:border-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs font-medium focus:bg-white focus:border-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-100 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    placeholder="••••••••"
                    class="w-full px-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs font-medium focus:bg-white focus:border-purple-500 focus:outline-none focus:ring-4 focus:ring-purple-100 transition">
            </div>

            <button type="submit" class="w-full pill-btn-purple py-3.5 text-xs font-bold active:scale-95">
                Register Akun Baru ⟶
            </button>
        </form>

        <div class="text-center text-xs text-gray-500 font-medium">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-purple-600 font-bold hover:underline">
                Login di sini
            </a>
        </div>

    </div>

</body>

</html>
