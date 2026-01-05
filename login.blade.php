<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Inventaris</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind (Breeze default) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-indigo-600 to-purple-700">

<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">

    {{-- HEADER --}}
    <div class="text-center mb-6">
        <div class="mx-auto w-16 h-16 flex items-center justify-center
                    rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600
                    text-white text-2xl mb-3">
            🏢
        </div>
        <h1 class="text-xl font-bold text-gray-800">
            Sistem Inventaris Barang
        </h1>
        <p class="text-sm text-gray-500">
            Silakan login untuk mengakses sistem
        </p>
    </div>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-100 p-3 rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FORM LOGIN --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm text-gray-600">Email / Username</label>
            <input type="text" name="email" required autofocus
                   class="w-full mt-1 px-4 py-2 border rounded-lg
                          focus:ring focus:ring-indigo-200">
        </div>

        <div>
            <label class="text-sm text-gray-600">Password</label>
            <input type="password" name="password" required
                   class="w-full mt-1 px-4 py-2 border rounded-lg
                          focus:ring focus:ring-indigo-200">
        </div>

        <button type="submit"
                class="w-full py-2 rounded-xl text-white font-semibold
                       bg-gradient-to-r from-indigo-600 to-purple-600
                       hover:opacity-90 transition">
            Masuk ke Sistem
        </button>
    </form>

    {{-- FOOTER --}}
    <div class="mt-6 text-center text-sm text-gray-500 bg-gray-100 rounded-lg p-3">
        <p>Akun Demo</p>
        <p>
            Email: <b>admin@gmail.com</b><br>
            Password: <b>password</b>
        </p>
    </div>

</div>

</body>
</html>
