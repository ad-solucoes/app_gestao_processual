<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgrupamentoAssunto;

class AgrupamentosAssuntoTableSeeder extends Seeder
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
                'agrupamento_assunto_nome' => 'Aquisição'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            AgrupamentoAssunto::create($data[$i]);
        }
    }
}
