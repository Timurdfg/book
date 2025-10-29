@extends('layouts.app')

@section('title', 'Регистрация - Буквоежка')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-gray-800 rounded-2xl shadow-2xl border-2 border-purple-500 overflow-hidden">
        <!-- Заголовок -->
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-6 text-center">
            <h2 class="text-3xl font-bold text-white">🚀 Регистрация</h2>
            <p class="text-purple-200 mt-2">Создайте свой аккаунт в Буквоежке</p>
        </div>
        
        <!-- Форма -->
        <div class="p-8">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="space-y-6">
                    <!-- ФИО -->
                    <div>
                        <label for="name" class="block text-lg font-medium text-gray-300 mb-3">👤 ФИО *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Введите ваше полное имя"
                               required autofocus>
                        @error('name')
                            <p class="text-red-400 text-sm mt-2 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Телефон -->
                    <div>
                        <label for="phone" class="block text-lg font-medium text-gray-300 mb-3">📞 Телефон *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="+7 (999) 999-99-99"
                               required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-lg font-medium text-gray-300 mb-3">📧 Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="your@email.com"
                               required>
                        @error('email')
                            <p class="text-red-400 text-sm mt-2 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Логин -->
                    <div>
                        <label for="login" class="block text-lg font-medium text-gray-300 mb-3">👤 Логин *</label>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Придумайте уникальный логин"
                               required>
                        @error('login')
                            <p class="text-red-400 text-sm mt-2 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Пароль -->
                    <div>
                        <label for="password" class="block text-lg font-medium text-gray-300 mb-3">🔒 Пароль *</label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Минимум 6 символов"
                               required>
                        @error('password')
                            <p class="text-red-400 text-sm mt-2 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Подтверждение пароля -->
                    <div>
                        <label for="password_confirmation" class="block text-lg font-medium text-gray-300 mb-3">🔒 Подтверждение пароля *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="w-full px-4 py-3 bg-gray-700 border-2 border-gray-600 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Повторите ваш пароль"
                               required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white text-xl font-bold py-4 px-6 rounded-xl transition duration-200 border-2 border-purple-500 shadow-lg hover:shadow-xl transform hover:-translate-y-1 mt-8">
                    🚀 Зарегистрироваться
                </button>
            </form>

            <div class="text-center mt-6">
                <p class="text-gray-400">Уже есть аккаунт?</p>
                <a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 transition duration-200 font-semibold text-lg inline-flex items-center space-x-2 mt-2">
                    <span>🔐</span>
                    <span>Войти в систему</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection