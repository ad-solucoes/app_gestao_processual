<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use App\Models\LicitacaoItemTemp;

class ItensLicitacaoImport implements ToModel, WithHeadingRow
{    
    private $licitacao;

    public function __construct($licitacao)
    {
        $this->licitacao = $licitacao;
    }

    public function model(array $row)
    {
        return new LicitacaoItemTemp([
			'li_licitacao_id'  => $this->licitacao->licitacao_id,
            'li_item' => $row['item'],
            'li_objeto' => $row['objeto'],
            'li_unidade' => $row['unidade'],
            'li_marca' => $row['marca'],
            'li_modelo' => $row['modelo'],
            'li_quantidade' => $row['quantidade'],
            'li_valor_unitario' => $row['valor_unitario']
        ]);
    }
}
