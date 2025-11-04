<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fornecedor;

class FornecedoresTableSeeder extends Seeder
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
                'fornecedor_nome' => 'Empresa Teste para Processo',
                'fornecedor_tipo_pessoa' => 'juridica',
                'fornecedor_documento' => '12.345.678/0001-32',
                'fornecedor_endereco' => 'Rua Teste Fulano de Tal, 235, Centro, Cidade Qualquer/FG'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Fornecedor::create($data[$i]);
        }
    }
}
