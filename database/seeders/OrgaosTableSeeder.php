<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Orgao;

class OrgaosTableSeeder extends Seeder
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
                'orgao_nome' => 'Setor de Instrução Processual',
                'orgao_sigla' => 'SIP',
                'orgao_gestor_nome' => 'Higo Constantino Santos',
                'orgao_funcao' => 'Responsável Setor',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 614, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sip.jpg'
            ],
            [
                'orgao_nome' => 'Gabinete da Prefeita',
                'orgao_sigla' => 'GP',
                'orgao_gestor_nome' => 'Lívia Carla da Silva Alves',
                'orgao_funcao' => 'Prefeita',
                'orgao_portaria_numero' => '001/2021',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 617, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_gp.jpg'
            ],
            [
                'orgao_nome' => 'Secretaria Municipal de Finanças',
                'orgao_sigla' => 'SMF',
                'orgao_gestor_nome' => 'José Antônio Veríssimo dos Santos',
                'orgao_funcao' => 'Secretário Municipal de Finanças',
                'orgao_portaria_numero' => '014/2021',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 614, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_smf.jpg'
            ],
            [
                'orgao_nome' => 'Secretaria Municipal de Administração',
                'orgao_sigla' => 'ADM-GS',
                'orgao_requisitante' => 1,
                'orgao_gestor_nome' => 'Hervert Cosmo da Silva Alves',
                'orgao_funcao' => 'Secretário Municipal de Administração',
                'orgao_portaria_numero' => '004/2021',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 617, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sma_sc.jpg'
            ],
            [
                'orgao_nome' => 'Secretaria Municipal de Educação',
                'orgao_sigla' => 'SEMED-GS',
                'orgao_requisitante' => 1,
                'orgao_gestor_nome' => 'Gustavo de Medeiros da Silva',
                'orgao_funcao' => 'Secretário Municipal de Educação',
                'orgao_portaria_numero' => '021/2021',
                'orgao_endereco' => 'Avenida Cecília Candida da Silva, s/n, Ilha da Croa, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sme.jpg'
            ],
            [
                'orgao_nome' => 'Secretaria Municipal de Saúde',
                'orgao_sigla' => 'SMS-GS',
                'orgao_requisitante' => 1,
                'orgao_gestor_nome' => 'Aurélia da Silva Silveira',
                'orgao_funcao' => 'Secretária Municipal de Saúde',
                'orgao_portaria_numero' => '042/2021',
                'orgao_endereco' => 'Avenida Cecília Candida da Silva, s/n, Ilha da Croa, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sms.jpg'
            ],
            [
                'orgao_nome' => 'Setor de Compras',
                'orgao_sigla' => 'ADM-SC',
                'orgao_gestor_nome' => 'Anne Cássia da Silva',
                'orgao_funcao' => 'Responsável Setor de Compras',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 614, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sma_sc.jpg'
            ],
            [
                'orgao_nome' => 'Comissão Permanente de Licitação',
                'orgao_sigla' => 'CPL',
                'orgao_gestor_nome' => 'Lucas da Silva Duarte',
                'orgao_funcao' => 'Responsável CPL',
                'orgao_endereco' => 'Avenida Pedro Cavalcante, 614, Centro, Barra de Santo Antônio/AL',
                'orgao_logo' => 'logo_sma_cpl.jpg'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            Orgao::create($data[$i]);
        }
    }
}
