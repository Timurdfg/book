<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'author',
        'title',
        'type',
        'status',
        'rejection_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isShareType()
    {
        return $this->type === 'share';
    }

    public function isWantType()
    {
        return $this->type === 'want';
    }

    // Убрали scopes чтобы избежать проблем
}