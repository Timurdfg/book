<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'name' => 'Администратор',
            'phone' => '+79999999999',
            'email' => 'admin@bookworm.ru',
            'login' => 'admin',
            'password' => Hash::make('bookworm'),
            'is_admin' => true,
        ]);

        // Создаем обычных пользователей
        User::factory(5)->create();

        // Создаем карточки
        Card::factory(20)->create();
    }
}