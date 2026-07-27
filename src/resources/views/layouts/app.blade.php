<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Bonus Navigator')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-950 text-white">
    <div class="flex min-h-screen">
        <!-- Left Sidebar -->
        <aside class="w-60 bg-gray-900 border-r border-gray-800 flex-shrink-0">
            <div class="p-4 border-b border-gray-800">
                <a href="/" class="text-xl font-bold text-amber-400">🎯 SBN</a>
            </div>
            <nav class="p-3 space-y-1">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('home') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>🏠</span> Главная
                </a>
                <a href="{{ route('bonuses.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('bonuses.*') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>📋</span> Бонусы
                </a>
                <a href="{{ route('brands.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('brands.*') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>🏢</span> Бренды
                </a>
                <hr class="border-gray-800 my-3">
                <a href="{{ route('seo-tool.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('seo-tool.*') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>🔧</span> SEO Tool
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.moderation') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>⚙️</span> Админка
                </a>
                <a href="{{ route('admin.parser') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('admin.parser') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>🤖</span> Парсер
                </a>
                <a href="{{ route('admin.affiliate') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
                   {{ request()->routeIs('admin.affiliate') ? 'bg-amber-600/20 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <span>📊</span> Affiliate
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>