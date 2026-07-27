<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель — SBN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white min-h-screen flex items-center justify-center">
    <div class="max-w-sm w-full p-8">
        <div class="text-center mb-8">
            <div class="text-4xl mb-2">🔐</div>
            <h1 class="text-2xl font-bold">SBN Admin</h1>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-900/50 border border-red-700 text-red-300 rounded text-sm">
                {{ $errors->first('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.authenticate') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-gray-400 mb-1">Логин</label>
                <input type="text" name="username" required
                    class="w-full rounded-lg bg-gray-800 border border-gray-700 px-4 py-2.5 text-white focus:border-amber-500">
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Пароль</label>
                <input type="password" name="password" required
                    class="w-full rounded-lg bg-gray-800 border border-gray-700 px-4 py-2.5 text-white focus:border-amber-500">
            </div>
            <button type="submit"
                class="w-full py-2.5 bg-amber-600 hover:bg-amber-500 rounded-lg font-semibold transition">
                Войти
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-gray-600">
            admin / admin123
        </div>
    </div>
</body>
</html>