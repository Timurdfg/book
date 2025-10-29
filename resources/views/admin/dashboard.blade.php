@extends('layouts.app')

@section('title', 'Панель администратора - Буквоежка')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Заголовок -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-4 sm:mb-6 border-2 border-purple-500">
        <h1 class="text-xl sm:text-2xl font-bold text-white mb-2">👑 Панель администратора</h1>
        <p class="text-purple-200 text-sm sm:text-base">Управление карточками пользователей</p>
    </div>

    <!-- Статистика -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 rounded-xl p-3 sm:p-4 border-2 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-200 text-xs sm:text-sm">На модерации</p>
                    <p class="text-lg sm:text-xl font-bold text-white">{{ $pendingCount }}</p>
                </div>
                <span class="text-xl sm:text-2xl">⏳</span>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-xl p-3 sm:p-4 border-2 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-200 text-xs sm:text-sm">Одобрено</p>
                    <p class="text-lg sm:text-xl font-bold text-white">{{ $approvedCount }}</p>
                </div>
                <span class="text-xl sm:text-2xl">✅</span>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-3 sm:p-4 border-2 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-200 text-xs sm:text-sm">Отклонено</p>
                    <p class="text-lg sm:text-xl font-bold text-white">{{ $rejectedCount }}</p>
                </div>
                <span class="text-xl sm:text-2xl">❌</span>
            </div>
        </div>
    </div>

    <!-- Фильтры -->
    <div class="bg-gray-800 rounded-xl p-4 mb-4 sm:mb-6 border border-gray-700">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard', ['filter' => 'pending']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'pending' ? 'bg-yellow-600 border-yellow-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ⏳ На модерации ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.dashboard', ['filter' => 'approved']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'approved' ? 'bg-green-600 border-green-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ✅ Одобренные ({{ $approvedCount }})
            </a>
            <a href="{{ route('admin.dashboard', ['filter' => 'rejected']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'rejected' ? 'bg-red-600 border-red-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                ❌ Отклоненные ({{ $rejectedCount }})
            </a>
            <a href="{{ route('admin.dashboard', ['filter' => 'all']) }}" 
               class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 border-2 {{ $filter === 'all' ? 'bg-purple-600 border-purple-500 text-white' : 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' }}">
                📋 Все карточки ({{ $totalCount }})
            </a>
        </div>
    </div>

    <!-- Карточки -->
    @if($cards->isEmpty())
        <div class="bg-gray-800 rounded-xl p-6 sm:p-8 text-center border-2 border-dashed border-gray-600">
            <div class="text-3xl sm:text-4xl mb-3">🎉</div>
            <h3 class="text-lg font-bold text-gray-400 mb-2">
                @if($filter === 'pending')
                    Все карточки обработаны!
                @else
                    Нет карточек для выбранного фильтра
                @endif
            </h3>
            <p class="text-gray-500 text-sm">Нет карточек, ожидающих модерации</p>
        </div>
    @else
        <div class="grid gap-3 sm:gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($cards as $card)
                <div class="bg-gray-800 rounded-xl p-4 border-l-4 
                    @if($card->status === 'approved') border-green-500
                    @elseif($card->status === 'rejected') border-red-500
                    @else border-yellow-500 @endif">
                    
                    <h3 class="font-bold text-white mb-2 text-sm sm:text-base">{{ $card->title }}</h3>
                    <p class="text-gray-400 mb-2 text-xs sm:text-sm flex items-center space-x-1">
                        <span>✍️</span>
                        <span>Автор: {{ $card->author }}</span>
                    </p>
                    <p class="mb-3">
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
                    </p>
                    <div class="bg-gray-700 rounded-lg p-3 mb-3 border border-gray-600">
                        <p class="text-xs text-gray-300">
                            <span class="font-semibold text-purple-400">👤 Пользователь:</span> {{ $card->user->name }}<br>
                            <span class="font-semibold text-purple-400">📧 Email:</span> {{ $card->user->email }}<br>
                            <span class="font-semibold text-purple-400">📅 Создано:</span> {{ $card->created_at->format('d.m.Y H:i') }}
                        </p>
                    </div>
                    
                    @if($card->status === 'pending')
                        <div class="space-y-2">
                            <form method="POST" action="{{ route('admin.cards.approve', $card) }}">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-3 rounded-lg transition duration-200 border border-green-500 text-xs sm:text-sm flex items-center justify-center space-x-1 font-semibold">
                                    <span>✅</span>
                                    <span>Одобрить</span>
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.cards.reject', $card) }}">
                                @csrf
                                <div class="mb-2">
                                    <textarea name="rejection_reason" placeholder="Причина отклонения..." 
                                              class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-red-500 text-xs transition duration-200" 
                                              rows="2" required></textarea>
                                </div>
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-lg transition duration-200 border border-red-500 text-xs sm:text-sm flex items-center justify-center space-x-1 font-semibold">
                                    <span>❌</span>
                                    <span>Отклонить</span>
                                </button>
                            </form>
                        </div>
                    @elseif($card->status === 'rejected' && $card->rejection_reason)
                        <div class="bg-red-900 rounded-lg p-3 border border-red-700">
                            <p class="text-red-300 text-xs">
                                <strong class="flex items-center space-x-1 mb-1">
                                    <span>📝</span>
                                    <span>Причина отклонения:</span>
                                </strong>
                                {{ $card->rejection_reason }}
                            </p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection