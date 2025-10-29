<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Простая проверка администратора
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $filter = $request->get('filter', 'pending');
        
        // Используем простые запросы без scope
        $query = Card::with('user');
        
        // Применяем фильтр
        if ($filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($filter === 'approved') {
            $query->where('status', 'approved');
        } elseif ($filter === 'rejected') {
            $query->where('status', 'rejected');
        }
        // 'all' - без фильтра
        
        $cards = $query->latest()->get();

        // Простые счетчики
        $pendingCount = Card::where('status', 'pending')->count();
        $approvedCount = Card::where('status', 'approved')->count();
        $rejectedCount = Card::where('status', 'rejected')->count();
        $totalCount = Card::count();

        return view('admin.dashboard', compact('cards', 'filter', 'pendingCount', 'approvedCount', 'rejectedCount', 'totalCount'));
    }

    public function approveCard(Card $card)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $card->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Карточка одобрена!');
    }

    public function rejectCard(Request $request, Card $card)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $card->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()->with('success', 'Карточка отклонена!');
    }
}