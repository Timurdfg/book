@extends('layouts.app')

@section('title', 'Вход - Буквоежка')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-gray-800 rounded-2xl shadow-2xl border-2 border-purple-500 overflow-hidden">
        <!-- Заголовок -->
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-6 text-center">
            <h2 class="text-3xl font-bold text-white">🔐 Вход в систему</h2>
            <p class="text-purple-200 mt-2">Войдите в ваш аккаунт Буквоежки</p>
        </div>
        
        <!-- Форма -->
        <div class="p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="space-y-6">
                    <!-- Логин -->
                    <div>
                        <label for="login" class="block text-lg font-medium text-gray-300 mb-3">👤 Логин</label>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Введите ваш логин"
                               required autofocus>
                        @error('login')
                            <p class="text-red-400 text-sm mt-2 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Пароль -->
                    <div>
                        <label for="password" class="block text-lg font-medium text-gray-300 mb-3">🔒 Пароль</label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Введите ваш пароль"
                               required>
                    </div>

                    <!-- Запомнить меня -->
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="remember" name="remember" class="h-5 w-5 text-purple-600 bg-gray-700 border-2 border-gray-600 rounded focus:ring-purple-500">
                        <label for="remember" class="text-lg text-gray-300">Запомнить меня</label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white text-xl font-bold py-4 px-6 rounded-xl transition duration-200 border-2 border-purple-500 shadow-lg hover:shadow-xl transform hover:-translate-y-1 mt-6">
                    🔐 Войти в систему
                </button>
            </form>

            <div class="text-center mt-6">
                <p class="text-gray-400">Нет аккаунта?</p>
                <a href="{{ route('register') }}" class="text-purple-400 hover:text-purple-300 transition duration-200 font-semibold text-lg inline-flex items-center space-x-2 mt-2">
                    <span>🚀</span>
                    <span>Зарегистрироваться</span>
                </a>
            </div>

            <!-- Тестовый доступ -->
            <div class="mt-8 bg-gray-700 rounded-xl p-6 border-2 border-purple-500">
                <h3 class="text-lg font-semibold text-purple-400 mb-4 text-center">🔧 Тестовый доступ</h3>
                <div class="space-y-3">
                    <div class="bg-gray-600 p-4 rounded-lg border border-gray-500">
                        <h4 class="font-medium text-green-300 mb-2 flex items-center space-x-2">
                            <span>👑</span>
                            <span>Администратор</span>
                        </h4>
                        <div class="space-y-1 text-sm">
                            <p class="text-gray-300">Логин: <code class="bg-gray-700 px-2 py-1 rounded border border-gray-500">admin</code></p>
                            <p class="text-gray-300">Пароль: <code class="bg-gray-700 px-2 py-1 rounded border border-gray-500">bookworm</code></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection