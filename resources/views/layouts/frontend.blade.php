<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SMKN 15 Samarinda' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #f4f6fa;
        }

        .nav-link {
            position: relative;
            padding-bottom: 4px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0%;
            height: 2px;
            background-color: #2563eb;
            transition: 0.3s;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        
        .dropdown-wrapper {
            position: relative;
        }

        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.25s ease-in-out;
            pointer-events: none;
        }

        .dropdown-wrapper:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>
<body class="text-gray-800">

    <header class="bg-white shadow-md fixed top-0 left-0 w-full z-50 backdrop-blur-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            
            <div class="flex items-center space-x-3">
                <img src="{{ asset('storage/gallery/logo.png') }}"
                     class="w-10 h-10 object-contain"
                     alt="Logo Sekolah">

                <h1 class="text-xl font-bold tracking-wide">
                    SMKN 15 SAMARINDA
                </h1>
            </div>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">

                <a href="/" class="nav-link">Home</a>
                <a href="/profile" class="nav-link">Profil</a>

                <div class="dropdown-wrapper">
                    <button class="nav-link flex items-center gap-1 cursor-pointer select-none">
                        Layanan
                        <svg class="w-4 h-4 mt-1" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m19 9-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="dropdown-menu absolute bg-white shadow-lg rounded-md py-2 mt-2 w-48 z-50">
                        <a href="/visionmission" class="block px-4 py-2 hover:bg-gray-100">Visi & Misi</a>
                        <a href="/major" class="block px-4 py-2 hover:bg-gray-100">Jurusan</a>
                        <a href="/extracurricular" class="block px-4 py-2 hover:bg-gray-100">Ekstrakurikuler</a>
                        <a href="/facility" class="block px-4 py-2 hover:bg-gray-100">Fasilitas</a>
                        <a href="/ebook" class="block px-4 py-2 hover:bg-gray-100">Buku</a>
                        <a href="/gallery" class="block px-4 py-2 hover:bg-gray-100">Galeri</a>
                        <a href="/achievement" class="block px-4 py-2 hover:bg-gray-100">Prestasi</a>
                        <a href="/organization" class="block px-4 py-2 hover:bg-gray-100">Organisasi</a>
                    </div>
                </div>

                <a href="/news" class="nav-link">Berita</a>
                <a href="/ppdb" class="nav-link">PPDB</a>
                <a href="/contact" class="nav-link">Kontak</a>
            </nav>

        </div>
    </header>

    <main class="pt-28 pb-16 max-w-7xl mx-auto px-6">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-300 py-8">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">
                © 2025 SMKN 15 Samarinda — Sistem Informasi Sekolah
            </p>
        </div>
    </footer>

</body>
</html>
