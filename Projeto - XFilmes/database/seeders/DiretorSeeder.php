<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiretoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('diretores')->insert([
            [
                'nome' => "Joe Wright",
                'descricao' => "Diretor britânico conhecido por dirigir 'Orgulho e Preconceito' e 'O Apanhador de Sonhos'.",
                'nacionalidade_id' => 3
            ],
            [
                'nome' => "Joel Schumacher",
                'descricao' => "Diretor americano conhecido por dirigir 'O Fantasma da Ópera' e 'Batman Forever'.",
                'nacionalidade_id' => 2
            ],
            [
                'nome' => "George Lucas",
                'descricao' => "Criador e diretor da saga Star Wars.",
                'nacionalidade_id' => 2
            ],
            [
                'nome' => "Chris Columbus",
                'descricao' => "Diretor americano conhecido por dirigir os dois primeiros filmes de Harry Potter.",
                'nacionalidade_id' => 2
            ],
            [
                'nome' => "Julian Fellowes",
                'descricao' => "Roteirista e diretor britânico, criador de Downton Abbey.",
                'nacionalidade_id' => 3
            ],
        ]);
    }
}