<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NacionalidadesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nacionalidades')->insert([
            ['id' => 1, 'nome' => 'Brasileiro(a)'],
            ['id' => 2, 'nome' => 'Americano(a)'],
            ['id' => 3, 'nome' => 'Britânico(a)'],
        ]);
    }
}