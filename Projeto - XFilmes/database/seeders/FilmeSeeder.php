<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilmesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('filmes')->insert([
            [
                'nome' => "Orgulho e Preconceito",
                'descricao' => "Adaptação do clássico romance de Jane Austen sobre Elizabeth Bennet e Mr. Darcy.",
                'ano_lancamento' => 2005,
                'diretor_id' => 1,
                'produtora_id' => 2,
                'genero_id' => 4
            ],
            [
                'nome' => "O Fantasma da Ópera",
                'descricao' => "Adaptação do musical de Andrew Lloyd Webber sobre um fantasma que se apaixona por uma jovem cantora.",
                'ano_lancamento' => 2004,
                'diretor_id' => 2,
                'produtora_id' => 2,
                'genero_id' => 9
            ],
            [
                'nome' => "Star Wars: Episódio IV - Uma Nova Esperança",
                'descricao' => "A jornada de Luke Skywalker para se tornar um Jedi e derrotar o Império Galáctico.",
                'ano_lancamento' => 1977,
                'diretor_id' => 3,
                'produtora_id' => 2,
                'genero_id' => 6
            ],
            [
                'nome' => "Harry Potter e a Pedra Filosofal",
                'descricao' => "O início da jornada do jovem bruxo Harry Potter em Hogwarts.",
                'ano_lancamento' => 2001,
                'diretor_id' => 4,
                'produtora_id' => 2,
                'genero_id' => 7
            ],
            [
                'nome' => "Downton Abbey",
                'descricao' => "Filme baseado na série de TV sobre a família aristocrática Crawley e seus criados.",
                'ano_lancamento' => 2019,
                'diretor_id' => 5,
                'produtora_id' => 5,
                'genero_id' => 8
            ],
        ]);
    }
}