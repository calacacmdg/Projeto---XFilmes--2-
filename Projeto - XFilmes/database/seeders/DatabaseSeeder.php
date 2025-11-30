<?php

namespace Database\Seeders;

use App\Models\Nacionalidade;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Felipe',
            'email' => 'felipe@gmail.com',
        ]);


           $this->call([
                GeneroSeeder::class,
                NacionalidadesSeeder::class,
                GeneroSeeder::class,
                AtorSeeder::class,
                DiretoresSeeder::class,
                ProdutorasSeeder::class,
                FilmesSeeder::class,
           ]);
    }
}

class NacionalidadeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nacionalidades')->insert([
            ['id' => 1, 'nome' => 'Brasil'],
            ['id' => 2, 'nome' => 'Estados Unidos'],
            ['id' => 3, 'nome' => 'Reino Unido'],
        ]);
    }
}

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('generos')->insert([
            ['nome' => 'Ação'],
            ['nome' => 'Drama'],
            ['nome' => 'Fantasia'],
            ['nome' => 'Romance'],
            ['nome' => 'Música'],
        ]);
    }
}