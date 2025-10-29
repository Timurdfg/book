@extends('layouts.app')

@section('title', 'Главная - Буквоежка')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Герой секция -->
    <div class="text-center mb-8 sm:mb-12">
        <div class="bg-gray-800 rounded-xl sm:rounded-2xl p-6 sm:p-8 border-2 border-purple-500 shadow-lg mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-4xl font-bold text-purple-400 mb-3 sm:mb-4">📚 Буквоежка</h1>
            <p class="text-base sm:text-xl text-gray-300 mb-4 sm:mb-6">Платформа для обмена книгами между читателями</p>
            
            @auth
                <div class="bg-gray-700 rounded-xl p-4 sm:p-6 border border-purple-500">
                    <h2 class="text-lg sm:text-xl font-semibold text-purple-300 mb-3 sm:mb-4">С возвращением, {{ Auth::user()->name }}! 👋</h2>
                    
                    @if(Auth::user()->is_admin)
                        <p class="text-gray-300 mb-4 text-sm sm:text-base">Вы вошли с правами администратора</p>
                        <a href="{{ route('admin.dashboard') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white text-base sm:text-lg font-semibold px-4 sm:px-6 py-2 sm:py-3 rounded-xl transition duration-200 border-2 border-purple-500">
                            🛠️ Панель администратора
                        </a>
                    @else
                        <p class="text-gray-300 mb-4 text-sm sm:text-base">Что вы хотите сделать сегодня?</p>
                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 justify-center items-center">
                            <a href="{{ route('cards.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white text-base font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-purple-500 flex items-center space-x-2">
                                <span>📖</span>
                                <span>Мои карточки</span>
                            </a>
                            <a href="{{ route('cards.create') }}" class="bg-green-600 hover:bg-green-700 text-white text-base font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-green-500 flex items-center space-x-2">
                                <span>✨</span>
                                <span>Создать карточку</span>
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-gray-700 rounded-xl p-4 sm:p-6 border border-purple-500">
                    <h2 class="text-lg sm:text-xl font-semibold text-purple-300 mb-4">Присоединяйтесь к нашему сообществу книголюбов! 🌟</h2>
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 justify-center items-center mb-4">
                        <a href="{{ route('login') }}" class="bg-purple-600 hover:bg-purple-700 text-white text-base font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-purple-500">
                            🔐 Войти
                        </a>
                        <a href="{{ route('register') }}" class="bg-green-600 hover:bg-green-700 text-white text-base font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-green-500">
                            🚀 Регистрация
                        </a>
                    </div>
                    
                    <div class="bg-gray-600 rounded-lg p-4 border border-purple-500">
                        <h3 class="text-base font-semibold text-purple-400 mb-2">🔧 Тестовый доступ</h3>
                        <div class="grid gap-3 text-left">
                            <div class="bg-gray-700 p-3 rounded-lg border border-gray-600">
                                <h4 class="font-medium text-purple-300 mb-1 text-sm">Администратор</h4>
                                <p class="text-xs text-gray-300">Логин: <code class="bg-gray-800 px-1 py-0.5 rounded border border-gray-600">admin</code></p>
                                <p class="text-xs text-gray-300">Пароль: <code class="bg-gray-800 px-1 py-0.5 rounded border border-gray-600">bookworm</code></p>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Информация о сайте -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8 sm:mb-12">
        <div class="bg-gray-800 rounded-xl p-4 sm:p-6 border-2 border-purple-500">
            <div class="text-2xl sm:text-3xl mb-3">🤝</div>
            <h3 class="text-lg sm:text-xl font-bold text-purple-400 mb-2">Обмен книгами</h3>
            <p class="text-gray-300 text-sm sm:text-base">Делитесь книгами, которые уже прочитали, и находите новые для своей коллекции</p>
        </div>

        <div class="bg-gray-800 rounded-xl p-4 sm:p-6 border-2 border-green-500">
            <div class="text-2xl sm:text-3xl mb-3">📋</div>
            <h3 class="text-lg sm:text-xl font-bold text-green-400 mb-2">Простая система</h3>
            <p class="text-gray-300 text-sm sm:text-base">Создавайте карточки книг, которые хотите отдать или найти</p>
        </div>

        <div class="bg-gray-800 rounded-xl p-4 sm:p-6 border-2 border-blue-500">
            <div class="text-2xl sm:text-3xl mb-3">🛡️</div>
            <h3 class="text-lg sm:text-xl font-bold text-blue-400 mb-2">Модерация</h3>
            <p class="text-gray-300 text-sm sm:text-base">Все карточки проверяются администратором для безопасности сообщества</p>
        </div>
    </div>

    <!-- Как это работает -->
    <div class="bg-gray-800 rounded-xl p-4 sm:p-6 border-2 border-purple-500 mb-6 sm:mb-8">
        <h2 class="text-xl sm:text-2xl font-bold text-purple-400 mb-4 text-center">Как работает Буквоежка?</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="text-center">
                <div class="text-2xl mb-2">1️⃣</div>
                <h3 class="font-semibold text-white mb-1 text-sm sm:text-base">Регистрация</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Создайте аккаунт</p>
            </div>
            <div class="text-center">
                <div class="text-2xl mb-2">2️⃣</div>
                <h3 class="font-semibold text-white mb-1 text-sm sm:text-base">Создание карточки</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Добавьте книгу для обмена</p>
            </div>
            <div class="text-center">
                <div class="text-2xl mb-2">3️⃣</div>
                <h3 class="font-semibold text-white mb-1 text-sm sm:text-base">Модерация</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Админ проверяет карточку</p>
            </div>
            <div class="text-center">
                <div class="text-2xl mb-2">4️⃣</div>
                <h3 class="font-semibold text-white mb-1 text-sm sm:text-base">Обмен</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Находите книги и обменивайтесь</p>
            </div>
        </div>
    </div>

    <!-- Призыв к действию -->
    @guest
    <div class="text-center">
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl p-6 border-2 border-purple-500">
            <h2 class="text-lg sm:text-xl font-bold text-white mb-3">Готовы начать обмен книгами?</h2>
            <p class="text-purple-200 mb-4 text-sm sm:text-base">Присоединяйтесь к нашему сообществу сегодня!</p>
            <a href="{{ route('register') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-xl transition duration-200 border-2 border-green-500 inline-flex items-center space-x-2">
                <span>🚀</span>
                <span>Начать сейчас</span>
            </a>
        </div>
    </div>
    @endguest
</div>
@endsection