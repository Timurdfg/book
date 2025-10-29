<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all');
        
        $query = $user->cards();
        
        // Применяем фильтр
        if ($filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($filter === 'approved') {
            $query->where('status', 'approved');
        } elseif ($filter === 'rejected') {
            $query->where('status', 'rejected');
        } elseif ($filter === 'archived') {
            $query->where('status', 'archived');
        } elseif ($filter === 'active') {
            $query->whereIn('status', ['pending', 'approved']);
        }
        // 'all' - показываем все
        
        $cards = $query->latest()->get();

        // Счетчики для фильтров
        $allCount = $user->cards()->count();
        $activeCount = $user->cards()->whereIn('status', ['pending', 'approved'])->count();
        $pendingCount = $user->cards()->where('status', 'pending')->count();
        $approvedCount = $user->cards()->where('status', 'approved')->count();
        $rejectedCount = $user->cards()->where('status', 'rejected')->count();
        $archivedCount = $user->cards()->where('status', 'archived')->count();

        return view('cards.index', compact('cards', 'filter', 'allCount', 'activeCount', 'pendingCount', 'approvedCount', 'rejectedCount', 'archivedCount'));
    }

    public function create()
    {
        return view('cards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'type' => 'required|in:share,want',
        ]);

        Card::create([
            'user_id' => Auth::id(),
            ...$validated
        ]);

        return redirect()->route('cards.index')->with('success', 'Карточка отправлена на модерацию!');
    }

    public function destroy(Card $card)
    {
        if ($card->user_id !== Auth::id()) {
            abort(403);
        }

        $card->update(['status' => 'archived']);

        return redirect()->route('cards.index')->with('success', 'Карточка перемещена в архив!');
    }
}