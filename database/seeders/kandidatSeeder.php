<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\kandidat;

class kandidatSeeder extends Seeder
{
    public function run(): void
    {
        kandidat::create([
            'name' => '01. Ganjar-Mahfud ',
            'visi' => 'Visi: Mewujudkan Indonesia yang adil dan makmur.',
            'misi' => 'Misi: Peningkatan kualitas pendidikan dan kesehatan nasional.',
            'photo' => 'ganjar.jpeg',
        ]);

        kandidat::create([
            'name' => '02. Prabowo-Gibran',
            'visi' => 'Visi: Indonesia yang berdaulat dan sejahtera.',
            'misi' => 'Misi: Mendorong pembangunan ekonomi berkelanjutan dan pemerataan.',
            'photo' => 'prabsky.jpeg',
        ]);

        kandidat::create([
            'name' => '03. Ahok-Pramono',
            'visi' => 'Visi: Menuju indonesia aman dan makmur.',
            'misi' => ' Misi: Memberantas korupsi dan mendorong ekonomi.',
            'photo' => 'dispky.jpeg',
        ]);
    }
}