<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EnderecoEntrega;

class EnderecosEntregaTableSeeder extends Seeder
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
                'endereco_entrega_orgao_id' => 1,
                'endereco_entrega_nome' => 'Loteamento Rume Farias, s/n, Centro, Barra de Santo Antônio/AL, CEP: 57925-000, na Escola Municipal Edjackson Leocádio dos Santos'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            EnderecoEntrega::create($data[$i]);
        }
    }
}
