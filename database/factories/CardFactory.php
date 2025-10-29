<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'author' => $this->faker->name(),
            'title' => $this->faker->sentence(3),
            'type' => $this->faker->randomElement(['share', 'want']),
            'status' => 'pending',
        ];
    }

    public function share()
    {
        return $this->state([
            'type' => 'share',
        ]);
    }

    public function want()
    {
        return $this->state([
            'type' => 'want',
        ]);
    }

    public function approved()
    {
        return $this->state([
            'status' => 'approved',
        ]);
    }

    public function rejected()
    {
        return $this->state([
            'status' => 'rejected',
        ]);
    }
}