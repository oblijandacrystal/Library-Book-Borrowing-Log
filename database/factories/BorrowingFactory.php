<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory {
    public function definition(): array {
        return [
            'book_id' =>  Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('STU-01433'),
            'borrowed_at' => today()->subDays(2),
            'due_date' => today()->addDays(7),
            'returned_at' =>null,
        ];
    }

    public function returned(): static {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => today()->subDays(10),
            'due_date' => today()->subDays(3),
            'returned_at' => today()->subDays(2),
        ]);
    }

    public function borrowed(): static {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => today()->subDays(1),
            'due_date' => today()->addDays(7),
            'returned_at' => null,
        ]);
    }

    public function overdue(): static {
        return $this->state(fn (array $attributes) => [
            'borrowed_at' => today()->subDays(10),
            'due_date' => today()->subDays(2),
            'returned_at' => null
        ]);
    }
}