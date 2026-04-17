<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background-color: #050505;
            color: white;
            overflow-x: hidden;
        }

        .aurora-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            overflow: hidden;
            background: #0f172a;
        }

        .aurora-blob {
            position: absolute;
            filter: blur(90px);
            opacity: 0.5;
            animation: moveAurora 20s infinite alternate ease-in-out;
            border-radius: 50%;
        }

        .blob-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            will-change: transform;
        }

        .blob-1 {
            top: -10%;
            left: -10%;
            width: 50vw;
            height: 50vw;
            background: #7e22ce;
            animation-duration: 25s;
        }

        .blob-2 {
            top: 40%;
            right: -20%;
            width: 60vw;
            height: 60vw;
            background: #3b82f6;
            animation-delay: -5s;
        }

        .blob-3 {
            bottom: -20%;
            left: 20%;
            width: 55vw;
            height: 55vw;
            background: #06b6d4;
            animation-duration: 30s;
            animation-delay: -10s;
        }

        @keyframes moveAurora {
            0% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(50px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-30px, 40px) scale(0.9);
            }

            100% {
                transform: translate(40px, 60px) scale(1.05);
            }
        }

    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-black to-gray-800 text-white font-[Poppins]">

    <div class="aurora-bg">
        <div class="blob-wrapper" data-speed="0.03">
            <div class="aurora-blob blob-1"></div>
        </div>
        <div class="blob-wrapper" data-speed="0.06">
            <div class="aurora-blob blob-2"></div>
        </div>
        <div class="blob-wrapper" data-speed="0.04">
            <div class="aurora-blob blob-3"></div>
        </div>
    </div>

    <nav
        class="p-4 flex justify-between items-center backdrop-blur bg-white/5 border-b border-white/10 sticky top-0 z-50">
        <h1 class="text-xl font-bold tracking-wide">
            <a href="/">My Portfolio</a>
        </h1>
        <div class="flex items-center gap-4">
            @auth
                <a href="/projects/create"
                    class="text-sm bg-blue-500/20 text-blue-300 border border-blue-500/30 px-4 py-2 rounded-xl hover:bg-blue-500 hover:text-white transition">
                    + Project
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        class="text-sm bg-red-500/20 text-red-300 border border-red-500/30 px-4 py-2 rounded-xl hover:bg-red-500 hover:text-white transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="bg-gradient-to-r from-blue-500 to-purple-500 px-6 py-2 rounded-xl hover:scale-105 transition shadow-lg shadow-blue-500/20">
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <div class="p-6 max-w-6xl mx-auto">
        @yield('content')
    </div>

    <script>
        const wrappers = document.querySelectorAll('.blob-wrapper');
        
        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let currentX = mouseX;
        let currentY = mouseY;
        let hasMoved = false;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            if (!hasMoved) {
                hasMoved = true;
            }
        });

        function animate() {
            // Smooth easing
            currentX += (mouseX - currentX) * 0.05;
            currentY += (mouseY - currentY) * 0.05;

            // Update background blobs for "dragged" effect
            wrappers.forEach(wrapper => {
                const speed = parseFloat(wrapper.getAttribute('data-speed'));
                const offsetX = (currentX - window.innerWidth / 2) * speed;
                const offsetY = (currentY - window.innerHeight / 2) * speed;
                wrapper.style.transform = `translate(${offsetX}px, ${offsetY}px)`;
            });

            requestAnimationFrame(animate);
        }
        animate();
    </script>
</body>

</html>