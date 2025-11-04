<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Licitacao;

class LicitacoesTableSeeder extends Seeder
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
                'licitacao_fornecedor_id' => 1,
                'licitacao_modalidade_id' => 2,
                'licitacao_numero' => '4561/2021',
                'licitacao_data_inicio' => '2021-03-28',
                'licitacao_data_termino' => '2022-05-16'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Licitacao::create($data[$i]);
        }
    }
}
