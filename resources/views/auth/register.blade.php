<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register - Web Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Daftar Akun</h1>
            <p class="text-xs text-slate-500">Buat akun admin/operator</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm mb-1">Nama Lengkap</label>
                <input type="text" name="name"
                    class="w-full px-3 py-2 border rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email"
                    class="w-full px-3 py-2 border rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 border rounded-lg" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-3 py-2 border rounded-lg" required>
            </div>

            <button type="submit"
                class="w-full py-2 bg-fuchsia-600 hover:bg-fuchsia-700 text-white rounded-lg font-semibold">
                Daftar
            </button>

        </form>

        <p class="text-center text-xs text-slate-500 mt-6">
            Sudah punya akun?
            <a href="/login" class="text-sky-600">Login di sini</a>
        </p>

    </div>

</body>

</html>
