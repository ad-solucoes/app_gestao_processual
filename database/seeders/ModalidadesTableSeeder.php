<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Modalidade;

class ModalidadesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'modalidade_nome' => 'Dispensa'
            ],
            [
                'modalidade_nome' => 'Pregão Eletrônico'
            ],
            [
                'modalidade_nome' => 'Tomada de Preço'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Modalidade::create($data[$i]);
        }
    }
}
