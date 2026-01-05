<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-blue-100">

<div class="min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 bg-white rounded-xl shadow-xl overflow-hidden">

        <!-- LEFT : BRAND -->
        <div class="bg-[#0A2540] text-white p-10 flex flex-col justify-center">
            <div class="mb-6">

                <!-- LOGO INVENTARIS -->
                <img src="{{ asset('assets/logo/logo-inventaris.svg') }}"
                     alt="Logo Inventaris"
                     class="h-12 mb-4">

                <h1 class="text-2xl font-bold leading-tight">
                    Sistem Inventaris<br>Barang Kantor
                </h1>
            </div>

            <p class="text-blue-200 text-sm leading-relaxed mb-6">
                Aplikasi untuk mengelola data barang, kategori, lokasi,
                serta pemantauan stok inventaris kantor secara terstruktur
                dan aman.
            </p>

            <ul class="space-y-2 text-sm text-blue-100">
                <li>• Manajemen Barang</li>
                <li>• Kategori & Lokasi</li>
                <li>• Monitoring Stok</li>
                <li>• Akses Terproteksi</li>
            </ul>
        </div>

        <!-- RIGHT : LOGIN FORM -->
        <div class="p-10 flex flex-col justify-center">

            <h2 class="text-xl font-semibold text-slate-800 mb-1">
                Login Aplikasi
            </h2>
            <p class="text-sm text-slate-500 mb-6">
                Masukkan akun Anda untuk melanjutkan
            </p>

            {{ $slot }}

        </div>

    </div>

</div>

</body>
</html>
