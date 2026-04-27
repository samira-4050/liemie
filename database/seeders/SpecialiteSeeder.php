<?php

namespace Database\Seeders;

use App\Models\Specialite;
use Illuminate\Database\Seeder;

class SpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        $specialites = [
            ['nom' => 'Soins palliatifs', 'description' => 'Accompagnement des patients en fin de vie'],
            ['nom' => 'Pédiatrie', 'description' => 'Soins destinés aux enfants'],
            ['nom' => 'Plaies et cicatrisation', 'description' => 'Traitement des plaies chroniques'],
            ['nom' => 'Diabétologie', 'description' => 'Suivi des patients diabétiques'],
            ['nom' => 'Oncologie', 'description' => 'Soins aux patients atteints de cancer'],
        ];

        foreach ($specialites as $spec) {
            Specialite::create($spec);
        }
    }
}