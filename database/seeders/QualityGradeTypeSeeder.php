<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\QualityGradeType;

class QualityGradeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            ['grade_label' => 'A', 'description' => 'Premium quality - excellent appearance, no defects'],
            ['grade_label' => 'B', 'description' => 'Good quality - minor blemishes, good overall condition'],
            ['grade_label' => 'C', 'description' => 'Fair quality - noticeable defects but still marketable'],
        ];

        foreach ($grades as $grade) {
            QualityGradeType::create($grade);
        }
    }
}
