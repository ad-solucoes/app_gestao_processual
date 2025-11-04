<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assunto;

class AssuntosTableSeeder extends Seeder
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
                'assunto_agrupamento_id' => 1,
                'assunto_orgao_id' => 1,
                'assunto_nome' => 'Aquisição de Projetos Laboratório para Escola Municipal Edjackson Leocádio dos Santos'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Assunto::create($data[$i]);
        }
    }
}
