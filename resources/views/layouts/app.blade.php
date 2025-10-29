<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Буквоежка')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#faf5ff',
                            100: '#f3e8ff',
                            500: '#a855f7',
                            600: '#9333ea',
                            700: '#7c3aed',
                            800: '#6b21a8',
                            900: '#581c87',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">
    <!-- Навигация -->
    <nav class="bg-gray-800 border-b-2 border-purple-500 shadow-lg">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-lg sm:text-xl font-bold text-purple-400 hover:text-purple-300 transition duration-200 flex items-center space-x-2">
                        <span class="text-xl sm:text-2xl">📚</span>
                        <span class="hidden sm:inline">Буквоежка</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-2 sm:space-x-4">
                    @auth
                        <span class="text-purple-300 bg-gray-700 px-2 py-1 rounded-lg border border-purple-500 text-sm hidden sm:block">
                            Привет, {{ Auth::user()->name }}
                        </span>
                        @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-purple-300 transition duration-200 bg-gray-700 hover:bg-gray-600 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-gray-600 text-sm">
                                Админ панель
                            </a>
                        @else
                            <a href="{{ route('cards.index') }}" class="text-gray-300 hover:text-purple-300 transition duration-200 bg-gray-700 hover:bg-gray-600 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-gray-600 text-sm">
                                Мои карточки
                            </a>
                            <a href="{{ route('cards.create') }}" class="text-gray-300 hover:text-purple-300 transition duration-200 bg-gray-700 hover:bg-gray-600 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-gray-600 text-sm">
                                Создать
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-red-300 transition duration-200 bg-gray-700 hover:bg-red-900 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-gray-600 text-sm">
                                Выйти
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-purple-300 transition duration-200 bg-gray-700 hover:bg-gray-600 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-gray-600 text-sm">
                            Войти
                        </a>
                        <a href="{{ route('register') }}" class="text-gray-300 hover:text-purple-300 transition duration-200 bg-purple-600 hover:bg-purple-700 px-2 py-1 sm:px-3 sm:py-2 rounded-lg border border-purple-500 text-sm">
                            Регистрация
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Контент -->
    <main class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded-lg mb-4 text-sm sm:text-base">
                    <div class="flex items-center space-x-2">
                        <span>✅</span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded-lg mb-4 text-sm sm:text-base">
                    <div class="flex items-center space-x-2">
                        <span>❌</span>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded-lg mb-4 text-sm sm:text-base">
                    <div class="flex items-center space-x-2 mb-2">
                        <span>⚠️</span>
                        <span class="font-medium">Ошибки валидации:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>