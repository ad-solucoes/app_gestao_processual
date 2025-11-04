<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoDocumento;

class TiposDocumentoTableSeeder extends Seeder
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
                'tipo_documento_nome' => 'Nota Fiscal'
            ],
            [
                'tipo_documento_nome' => 'Nota Fiscal de Serviço'
            ],
            [
                'tipo_documento_nome' => 'Fatura'
            ],
            [
                'tipo_documento_nome' => 'Folha de Pagamento'
            ]
        ];
        
        for ($i=0; $i < count($data); $i++) { 
            TipoDocumento::create($data[$i]);
        }
    }
}
