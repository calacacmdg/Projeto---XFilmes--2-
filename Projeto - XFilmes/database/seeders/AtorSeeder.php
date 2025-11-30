<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('atores')->insert([
            ['nome' => "Keira Knightley",
            'descricao'=> "Conhecida por interpretar Elizabeth Bennet em Orgulho e Preconceito e Elizabeth Swann em Piratas do Caribe.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Matthew Macfadyen",
            'descricao'=> "Conhecido por interpretar Mr. Darcy em Orgulho e Preconceito.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Gerard Butler",
            'descricao'=> "Conhecido por interpretar o Fantasma em O Fantasma da Ópera.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Emmy Rossum",
            'descricao'=> "Conhecida por interpretar Christine Daaé em O Fantasma da Ópera.",
            'nacionalidade_id' => 2 ],

            ['nome' => "Harrison Ford",
            'descricao'=> "Lendário ator que interpretou Han Solo na trilogia original de Star Wars e Indiana Jones.",
            'nacionalidade_id' => 2 ],

            ['nome' => "Natalie Portman",
            'descricao'=> "Conhecida por interpretar Padmé Amidala na trilogia prequela de Star Wars.",
            'nacionalidade_id' => 2 ],

            ['nome' => "Mark Hamill",
            'descricao'=> "Conhecido por interpretar Luke Skywalker na trilogia original de Star Wars.",
            'nacionalidade_id' => 2 ],

            ['nome' => "Daniel Radcliffe",
            'descricao'=> "Conhecido por interpretar o Harry Potter nos filmes.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Emma Watson",
            'descricao'=> "Conhecida por interpretar Hermione Granger em Harry Potter.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Alan Rickman",
            'descricao'=> "Conhecido por interpretar Severus Snape em Harry Potter.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Hugh Bonneville",
            'descricao'=> "Conhecido por interpretar Robert Crawley, Conde de Grantham, na série Downton Abbey.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Maggie Smith",
            'descricao'=> "Lendária atriz conhecida por interpretar Violet Crawley na série Downton Abbey e Minerva McGonagall em Harry Potter.",
            'nacionalidade_id' => 3 ],
            
            ['nome' => "Ewan McGregor",
            'descricao'=> "Conhecido por interpretar Obi-Wan Kenobi jovem na trilogia Star Wars.",
            'nacionalidade_id' => 3 ],
            
            ['nome' => "Carrie Fisher",
            'descricao'=> "Conhecida eternamente como a Princesa Leia Organa na trilogia original de Star Wars.",
            'nacionalidade_id' => 2 ],

            ['nome' => "Rupert Grint",
            'descricao'=> "Conhecido por interpretar Rony Weasley de Harry Potter.",
            'nacionalidade_id' => 3 ],
            
            ['nome' => "Ralph Fiennes",
            'descricao'=> "Ator que deu vida ao vilão Lord Voldemort em Harry Potter.",
            'nacionalidade_id' => 3 ],

            ['nome' => "Michelle Dockery",
            'descricao'=> "Conhecida por interpretar Lady Mary Crawley na série Downton Abbey.",
            'nacionalidade_id' => 3 ],
            
            ['nome' => "Rosamund Pike",
            'descricao'=> "Conhecida por interpretar Jane Bennet em Orgulho e Preconceito.",
            'nacionalidade_id' => 3 ],
            
            ['nome' => "Patrick Wilson",
            'descricao'=> "Interpretou Raoul, Visconde de Chagny, em O Fantasma da Ópera.",
            'nacionalidade_id' => 2 ],

        ]);
    }
}