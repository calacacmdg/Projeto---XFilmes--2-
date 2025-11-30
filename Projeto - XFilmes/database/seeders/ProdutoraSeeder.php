<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutorasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produtoras')->insert([
            ['nome' => "Universal Pictures"],
            ['nome' => "Warner Bros. Pictures"],
            ['nome' => "20th Century Studios"],
            ['nome' => "Focus Features"],
            ['nome' => "Carnival Films"],
        ]);
    }
}