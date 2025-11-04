<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Solicitacao;

class SolicitacoesTableSeeder extends Seeder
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
                'solicitacao_orgao_id' => 6,
                'solicitacao_fornecedor_id' => 1,
                'solicitacao_licitacao_id' => 1,
                'solicitacao_tipo' => '1',
                'solicitacao_licitado' => 0,
                'solicitacao_numero' => '202203-0001',
                'solicitacao_numero_oficio' => '056/2022',
                'solicitacao_assunto' => 'Aquisição de Projetos Laboratório para Escola Municipal Edjackson Leocádio dos Santos',
                'solicitacao_objeto' => '02 (dois) PROJETOS LABORATÓRIO DE MATEMÁTICA – Fundamental II e 01 (um) PROJETO LABORATÓRIO DE CIÊNCIAS – Fundamental II, para implatação na Escola Municial Edjackson Leocádio dos Santos',
                'solicitacao_justificativa' => 'Os referidos objetos, visa fortalecer e desenvolver o aprendizado dos nossos alunos do Ensino Fundamental do 6º ao 9º Ano, buscando minimizar os prejuízos causados por essa pandemia. Os mesmos visa também a interação entre Professor e Aluno, como também entre os próprios alunos em sua socialização durante a permanência no convívio escolar no sistema presencial de ensino, aprimorando os conhecimentos para o ano letivo de 2022',
                'solicitacao_local_entrega' => 'Loteamento Rume Farias, s/n, Centro, Barra de Santo Antônio/AL, CEP: 57925-000, na Escola Municipal Edjackson Leocádio dos Santos',
                'solicitacao_fonte_recurso_id' => 1,
                'solicitacao_demais_informacoes' => 'Encaminhe o processo para setor contábil para veriifcação da disponilbilidade orçamentária',
                'solicitacao_data' => '2022-03-25'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Solicitacao::create($data[$i]);
        }
    }
}
