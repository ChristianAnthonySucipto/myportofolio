<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 flex items-center justify-center h-screen text-white">

    <form method="POST" action="{{ route('login') }}"
        class="bg-white/5 backdrop-blur-lg p-8 rounded-2xl border border-white/10 w-80 space-y-4">
        @csrf

        <h2 class="text-2xl font-bold text-center">🔐 Login</h2>

        <input type="text" name="username" placeholder="Username"
            class="w-full p-3 rounded bg-black/40 border border-gray-600">

        <input type="password" name="password" placeholder="Password"
            class="w-full p-3 rounded bg-black/40 border border-gray-600">

        <button class="w-full bg-gradient-to-r from-blue-500 to-purple-500 py-2 rounded">
            Login
        </button>
    </form>

</body>

</html>