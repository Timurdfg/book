@extends('layouts.app')

@section('title', 'Создание карточки - Буквоежка')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-gray-800 rounded-2xl shadow-2xl border-2 border-purple-500 overflow-hidden">
        <!-- Заголовок -->
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">✨ Создание карточки</h1>
            <p class="text-xl text-purple-200">Добавьте новую книгу для обмена с сообществом</p>
        </div>
        
        <!-- Форма -->
        <div class="p-8">
            <form method="POST" action="{{ route('cards.store') }}">
                @csrf
                
                <div class="space-y-8">
                    <!-- Автор -->
                    <div>
                        <label for="author" class="block text-xl font-bold text-gray-300 mb-4 flex items-center space-x-3">
                            <span>✍️</span>
                            <span>Автор книги *</span>
                        </label>
                        <input type="text" id="author" name="author" value="{{ old('author') }}" 
                               class="w-full px-6 py-4 bg-gray-700 border-2 border-gray-600 rounded-2xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Введите имя автора книги"
                               required>
                        @error('author')
                            <p class="text-red-400 text-lg mt-3 flex items-center space-x-2">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Название -->
                    <div>
                        <label for="title" class="block text-xl font-bold text-gray-300 mb-4 flex items-center space-x-3">
                            <span>📖</span>
                            <span>Название книги *</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" 
                               class="w-full px-6 py-4 bg-gray-700 border-2 border-gray-600 rounded-2xl text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500 text-lg transition duration-200" 
                               placeholder="Введите название книги"
                               required>
                        @error('title')
                            <p class="text-red-400 text-lg mt-3 flex items-center space-x-2">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Тип карточки -->
                    <div>
                        <label class="block text-xl font-bold text-gray-300 mb-4 flex items-center space-x-3">
                            <span>🎯</span>
                            <span>Тип карточки *</span>
                        </label>
                        <div class="space-y-4">
                            <!-- Готов поделиться -->
                            <label class="block cursor-pointer group">
                                <input type="radio" name="type" value="share" 
                                       class="hidden peer" 
                                       {{ old('type') === 'share' ? 'checked' : '' }} required>
                                <div class="bg-gray-700 border-2 border-gray-600 rounded-2xl p-6 transition duration-200 peer-checked:border-green-500 peer-checked:bg-green-900/20 group-hover:bg-gray-600">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-500 peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center">
                                            <div class="w-3 h-3 rounded-full bg-green-500 hidden peer-checked:block"></div>
                                        </div>
                                        <div>
                                            <div class="flex items-center space-x-3 mb-2">
                                                <span class="text-2xl">🎁</span>
                                                <span class="text-xl font-semibold text-white">Готов поделиться</span>
                                            </div>
                                            <p class="text-gray-400 text-lg">У меня есть эта книга и я готов поделиться ею с другими</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- Хочу в библиотеку -->
                            <label class="block cursor-pointer group">
                                <input type="radio" name="type" value="want" 
                                       class="hidden peer" 
                                       {{ old('type') === 'want' ? 'checked' : '' }} required>
                                <div class="bg-gray-700 border-2 border-gray-600 rounded-2xl p-6 transition duration-200 peer-checked:border-blue-500 peer-checked:bg-blue-900/20 group-hover:bg-gray-600">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-500 peer-checked:border-blue-500 peer-checked:bg-blue-500 flex items-center justify-center">
                                            <div class="w-3 h-3 rounded-full bg-blue-500 hidden peer-checked:block"></div>
                                        </div>
                                        <div>
                                            <div class="flex items-center space-x-3 mb-2">
                                                <span class="text-2xl">📥</span>
                                                <span class="text-xl font-semibold text-white">Хочу в свою библиотеку</span>
                                            </div>
                                            <p class="text-gray-400 text-lg">Ищу эту книгу для пополнения своей коллекции</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('type')
                            <p class="text-red-400 text-lg mt-3 flex items-center space-x-2">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="mt-12 flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white text-xl font-bold py-5 px-8 rounded-2xl transition duration-200 border-2 border-purple-500 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center space-x-3">
                        <span>🚀</span>
                        <span>Отправить на модерацию</span>
                    </button>
                    <a href="{{ route('cards.index') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white text-xl font-bold py-5 px-8 rounded-2xl transition duration-200 border-2 border-gray-500 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center space-x-3">
                        <span>↩️</span>
                        <span>Вернуться назад</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection