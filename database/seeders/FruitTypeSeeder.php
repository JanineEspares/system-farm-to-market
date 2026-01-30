<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FruitType;

class FruitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fruits = [
            'Mango',
            'Banana',
            'Apple',
            'Orange',
            'Pineapple',
            'Papaya',
            'Grapes',
            'Watermelon',
        ];

        foreach ($fruits as $fruit) {
            FruitType::create(['fruit_name' => $fruit]);
        }
    }
}
