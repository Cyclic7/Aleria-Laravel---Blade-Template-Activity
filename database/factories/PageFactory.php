<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PageFactory extends Factory
{
    public function definition(): array
    {
        static $index = 0;
        $titles = ['Home', 'About', 'Contact'];

        return [
            'title' => $titles[$index++ % count($titles)],
            'content' => $this->faker->paragraph(3),
        ];
    }
}
