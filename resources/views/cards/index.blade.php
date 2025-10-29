@extends('layouts.app')

@section('title', 'Мои карточки - Буквоежка')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Заголовок -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-4 sm:mb-6 border-2 border-purple-500">
        <h1 class="text-xl sm:text-2xl font-bold text-white mb-2">📚 Мои карточки</h1>
        <p class="text-purple-200 text-sm sm:text-base">Управляйте вашими книжными карточками</p>
    </div>

    <!-- Фильтры -->
    <div class="bg-gray-800 rounded-xl p-4 mb-4 sm:mb-6 border border-gray-700">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('cards.index', ['filter' => 'all']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'all' ? 'bg-purple-600 border-purple-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                📋 Все ({{ Auth::user()->cards()->count() }})
            </a>
            <a href="{{ route('cards.index', ['filter' => 'active']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'active' ? 'bg-green-600 border-green-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                🟢 Активные ({{ Auth::user()->activeCards()->count() }})
            </a>
            <a href="{{ route('cards.index', ['filter' => 'pending']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'pending' ? 'bg-yellow-600 border-yellow-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ⏳ На модерации ({{ Auth::user()->cards()->where('status', 'pending')->count() }})
            </a>
            <a href="{{ route('cards.index', ['filter' => 'approved']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'approved' ? 'bg-green-600 border-green-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ✅ Одобренные ({{ Auth::user()->cards()->where('status', 'approved')->count() }})
            </a>
            <a href="{{ route('cards.index', ['filter' => 'rejected']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'rejected' ? 'bg-red-600 border-red-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ❌ Отклоненные ({{ Auth::user()->cards()->where('status', 'rejected')->count() }})
            </a>
            <a href="{{ route('cards.index', ['filter' => 'archived']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'archived' ? 'bg-gray-600 border-gray-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                📦 Архив ({{ Auth::user()->cards()->where('status', 'archived')->count() }})
            </a>
        </div>
    </div>

    <!-- Карточки -->
    @if($cards->isEmpty())
        <div class="bg-gray-800 rounded-xl p-8 text-center border-2 border-dashed border-gray-600">
            <div class="text-4xl mb-4">📭</div>
            <h3 class="text-lg font-bold text-gray-400 mb-2">
                @if($filter === 'all')
                    У вас пока нет карточек
                @else
                    Нет карточек для выбранного фильтра
                @endif
            </h3>
            <p class="text-gray-500 text-sm mb-4">Создайте свою первую карточку книги!</p>
            <a href="{{ route('cards.create') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-green-500 inline-flex items-center space-x-2 text-sm">
                <span>✨</span>
                <span>Создать карточку</span>
            </a>
        </div>
    @else
        <div class="grid gap-3 sm:gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($cards as $card)
                <div class="bg-gray-800 rounded-xl p-4 border-l-4 
                    @if($card->status === 'approved') border-green-500
                    @elseif($card->status === 'rejected') border-red-500
                    @elseif($card->status === 'pending') border-yellow-500
                    @else border-gray-500 @endif hover:shadow-lg transition duration-200">
                    
                    <!-- Заголовок и автор -->
                    <div class="mb-3">
                        <h3 class="font-bold text-white mb-1 text-sm sm:text-base line-clamp-2">{{ $card->title }}</h3>
                        <p class="text-gray-400 text-xs sm:text-sm flex items-center space-x-1">
                            <span>✍️</span>
                            <span>{{ $card->author }}</span>
                        </p>
                    </div>

                    <!-- Тип карточки -->
                    <div class="mb-3">
                        <span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs font-semibold 
                            @if($card->isShareType()) bg-green-900 text-green-300 border border-green-700
                            @else bg-blue-900 text-blue-300 border border-blue-700 @endif">
                            @if($card->isShareType())
                                <span>🎁</span>
                                <span>Готов поделиться</span>
                            @else
                                <span>📥</span>
                                <span>Хочу в библиотеку</span>
                            @endif
                        </span>
                    </div>

                    <!-- Статус -->
                    <div class="mb-3">
                        <p class="text-xs sm:text-sm">
                            @if($card->status === 'pending') 
                                <span class="text-yellow-400 font-semibold flex items-center space-x-1">
                                    <span>⏳</span>
                                    <span>На модерации</span>
                                </span>
                            @elseif($card->status === 'approved') 
                                <span class="text-green-400 font-semibold flex items-center space-x-1">
                                    <span>✅</span>
                                    <span>Одобрено</span>
                                </span>
                            @elseif($card->status === 'rejected') 
                                <span class="text-red-400 font-semibold flex items-center space-x-1">
                                    <span>❌</span>
                                    <span>Отклонено</span>
                                </span>
                            @elseif($card->status === 'archived') 
                                <span class="text-gray-400 font-semibold flex items-center space-x-1">
                                    <span>📦</span>
                                    <span>В архиве</span>
                                </span>
                            @endif
                        </p>
                    </div>
                    
                    <!-- Причина отклонения -->
                    @if($card->rejection_reason)
                        <div class="mb-3 p-3 bg-red-900 rounded-lg border border-red-700">
                            <p class="text-red-300 text-xs">
                                <strong class="flex items-center space-x-1 mb-1">
                                    <span>📝</span>
                                    <span>Причина отклонения:</span>
                                </strong>
                                {{ $card->rejection_reason }}
                            </p>
                        </div>
                    @endif

                    <!-- Кнопка удаления -->
                    @if($card->status !== 'archived')
                        <form method="POST" action="{{ route('cards.destroy', $card) }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-lg transition duration-200 border border-red-500 text-xs sm:text-sm flex items-center justify-center space-x-1 font-semibold">
                                <span>🗑️</span>
                                <span>Удалить</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Кнопка создания новой карточки -->
    <div class="text-center mt-6">
        <a href="{{ route('cards.create') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold px-4 py-2 rounded-xl transition duration-200 border-2 border-green-500 inline-flex items-center space-x-2 text-sm">
            <span>✨</span>
            <span>Создать новую карточку</span>
        </a>
    </div>
</div>
@endsection