<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::truncate(); // clear existing data
        Page::factory()->count(3)->create();
    }
}
