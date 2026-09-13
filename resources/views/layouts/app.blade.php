<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Christian Anthony Sucipto - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9FE;
            color: #2D3748;
            overflow-x: hidden;
        }

        /* Organic Background Blobs */
        .bg-blob-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            filter: blur(80px);
            opacity: 0.45;
            border-radius: 50%;
            animation: floatBlob 22s infinite alternate ease-in-out;
        }

        .blob-1 {
            top: -15%;
            right: -10%;
            width: 55vw;
            height: 55vw;
            background: linear-gradient(135deg, #5846E0 0%, #8E7CFF 100%);
        }

        .blob-2 {
            bottom: -20%;
            left: -15%;
            width: 60vw;
            height: 60vw;
            background: linear-gradient(135deg, #6C5CE7 0%, #A29BFE 100%);
            animation-delay: -7s;
        }

        .blob-3 {
            top: 45%;
            left: 30%;
            width: 35vw;
            height: 35vw;
            background: #E0D9FF;
            animation-delay: -14s;
            opacity: 0.6;
        }

        @keyframes floatBlob {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, -50px) scale(1.08); }
            100% { transform: translate(-30px, 30px) scale(0.95); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F8F9FE;
        }
        ::-webkit-scrollbar-thumb {
            background: #C4B5FD;
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #8B5CF6;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col antialiased selection:bg-purple-500 selection:text-white">

    <!-- Background Blobs -->
    <div class="bg-blob-container">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- Top Navigation Bar -->
    <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-md border-b border-purple-100/60 shadow-xs transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-500 text-white font-black text-lg flex items-center justify-center shadow-md shadow-purple-500/30 group-hover:scale-105 transition duration-300">
                    C
                </div>
                <span class="text-xl font-extrabold tracking-tight text-gray-900 group-hover:text-purple-600 transition">
                    Christian<span class="text-purple-600">.</span>
                </span>
            </a>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600">
                <a href="/#home" class="hover:text-purple-600 transition">Home</a>
                <a href="/#about" class="hover:text-purple-600 transition">About</a>
                <a href="/#skills" class="hover:text-purple-600 transition">Skills</a>
                <a href="/#portfolio" class="hover:text-purple-600 transition">Portfolio</a>
                <a href="/#contact" class="hover:text-purple-600 transition">Contact</a>
            </div>

            <!-- Auth / Actions -->
            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-purple-50 text-purple-700 font-bold text-xs border border-purple-200/60">
                        <span>👤</span> {{ Auth::user()->name }}
                    </span>

                    <a href="{{ route('projects.create') }}" 
                        class="text-xs font-bold px-4 py-2 rounded-full bg-purple-100 hover:bg-purple-200 text-purple-700 transition">
                        + Proyek
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                            class="text-xs font-bold px-4 py-2 rounded-full bg-gray-100 hover:bg-red-50 text-gray-600 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                        class="text-xs font-bold text-gray-700 hover:text-purple-600 px-3 py-2 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" 
                        class="text-xs font-bold px-5 py-2.5 rounded-full bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 hover:from-indigo-700 hover:to-purple-700 text-white shadow-md shadow-purple-500/25 hover:shadow-purple-500/40 hover:scale-105 active:scale-95 transition duration-200">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white/60 backdrop-blur-md border-t border-purple-100/60 py-8 text-center text-xs text-gray-500">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 font-bold text-gray-700">
                <div class="w-6 h-6 rounded-lg bg-purple-600 text-white text-xs flex items-center justify-center font-black">C</div>
                Christian Anthony Sucipto
            </div>
            <p>© {{ date('Y') }} All Rights Reserved. Computer Science @ Binus Malang B2028.</p>
            <div class="flex items-center gap-4 text-gray-400 font-medium">
                <a href="https://github.com" target="_blank" class="hover:text-purple-600 transition">GitHub</a>
                <a href="https://linkedin.com" target="_blank" class="hover:text-purple-600 transition">LinkedIn</a>
                <a href="https://instagram.com" target="_blank" class="hover:text-purple-600 transition">Instagram</a>
            </div>
        </div>
    </footer>

</body>

</html>