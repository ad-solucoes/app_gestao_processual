<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SolicitacaoItem;

class SolicitacoesItensTableSeeder extends Seeder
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
                'si_solicitacao_id' => 1,
                'si_ata_numero_ano' => '34/2021',
                'si_item' => 'Kit/Conjunto 04',
                'si_objeto' => 'LABORATÓRIO DE CIÊNCIAS – Fundamental II: Armário de aço para armazenagem dos equipamentos garantindo segurança no seu manuseio, com 100 livros por série totalizando 400 livros + 08 livros do professor com conteúdo de apoio e lista de atividades',
                'si_quantidade' => '1',
                'si_valor_unitario' => '85790.00'
            ],
            [
                'si_solicitacao_id' => 1,
                'si_ata_numero_ano' => '34/2021',
                'si_item' => 'Kit/Conjunto 06',
                'si_objeto' => 'LABORATÓRIO DE MATEMÁTICA – Fundamental II: Acompanha um armário de aço para armazenagem dos equipamentos e 80 livros de atividades p/ série, totalizando 320 livros + 8 livros do professor contendo cronograma de aulas, conteúdo de apoio, lista para acompanhamento e desenvolvimento dos alunos em todas as séries atendidas',
                'si_quantidade' => '2',
                'si_valor_unitario' => '53900.00'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            SolicitacaoItem::create($data[$i]);
        }
    }
}
