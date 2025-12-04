<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Web Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Login Admin</h1>
            <p class="text-xs text-slate-500">Masuk untuk mengelola website sekolah</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-2 bg-rose-100 text-rose-600 text-xs rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email"
                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-sky-500"
                    required>
            </div>

            <div class="mb-6">
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-sky-500"
                    required>
            </div>

            <button type="submit"
                class="w-full py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg font-semibold">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-slate-600 mt-4">
            Anda belum punya akun?
            <a href="{{ route('register') }}" class="text-sky-600 font-semibold hover:underline">
                Register
            </a>
        </p>

        <p class="text-center text-xs text-slate-500 mt-6">
            © {{ date('Y') }} Web Sekolah
        </p>

    </div>

</body>

</html>
