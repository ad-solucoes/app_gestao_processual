<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FonteRecurso;

class FontesRecursoTableSeeder extends Seeder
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
                'fonte_recurso_orgao_id' => 1,
                'fonte_recurso_nome' => 'PNAE - Programa Nacional de Alimentação Escolar'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            FonteRecurso::create($data[$i]);
        }
    }
}
