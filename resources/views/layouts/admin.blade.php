<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .sidebar {
            background: linear-gradient(180deg, #164eb9, #0d2a64);
        }

        .sidebar a {
            transition: 0.2s ease;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.18);
            padding-left: 22px;
        }
    </style>
</head>

<body class="min-h-screen flex bg-slate-100">

    <aside class="sidebar w-64 text-white fixed h-full shadow-xl">

        <div class="p-6 border-b border-blue-800/40">
            <h1 class="text-2xl font-bold leading-tight">SMKN 15<br>SAMARINDA</h1>
        </div>

        <nav class="p-4 space-y-1 text-sm font-medium">

            <a href="{{ route('admin.dashboard') }}" class="block py-1.5">Dashboard</a>
            <a href="{{ route('admin.profiles.index') }}" class="block py-1.5">Profiles</a>
            <a href="{{ route('admin.visionmission.index') }}" class="block py-1.5">Vision & Mission</a>
            <a href="{{ route('admin.major.index') }}" class="block py-1.5">Jurusan</a>
            <a href="{{ route('admin.extracurricular.index') }}" class="block py-1.5">Ekstrakurikuler</a>
            <a href="{{ route('admin.facility.index') }}" class="block py-1.5">Fasilitas</a>
            <a href="{{ route('admin.ebook.index') }}" class="block py-1.5">Buku</a>
            <a href="{{ route('admin.gallery.index') }}" class="block py-1.5">Gallery</a>
            <a href="{{ route('admin.news.index') }}" class="block py-1.5">News</a>
            <a href="{{ route('admin.achievement.index') }}" class="block py-1.5">Prestasi</a>
            <a href="{{ route('admin.organization.index') }}" class="block py-1.5">Organisasi</a>
            <a href="{{ route('admin.contacts.index') }}" class="block py-1.5">Contacts</a>
            <a href="{{ route('admin.ppdb.index') }}" class="block py-1.5">PPDB</a>


        </nav>

        <div class="absolute bottom-0 w-full p-4 border-t border-blue-800/40">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-semibold">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="ml-64 w-full">

        <header class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
            <h1 class="text-xl font-semibold text-gray-700">@yield('title')</h1>

            <div class="flex items-center gap-4">
                <input type="text"
                    placeholder="Search..."
                    class="border px-3 py-2 rounded-lg w-56 shadow-sm">
                <img src="{{ asset('storage/gallery/logo.png') }}"
                     alt="Foto Admin"
                     class="w-11 h-11 rounded-full shadow object-cover">
            </div>
        </header>

        <div class="p-6">
            @yield('content')
        </div>

    </main>

</body>
</html>
