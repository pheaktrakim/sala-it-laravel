<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::create([
            'name' => 'First Sample Item',
            'description' => 'This is the first sample item retrieved from SQLite database.',
        ]);

        Item::create([
            'name' => 'Second Sample Item',
            'description' => 'This is the second sample item retrieved from SQLite database.',
        ]);

        Item::create([
            'name' => 'Third Sample Item',
            'description' => 'This is the third sample item retrieved from SQLite database.',
        ]);
    }
}
