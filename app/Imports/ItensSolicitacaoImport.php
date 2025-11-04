<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use App\Models\SolicitacaoItemTemp;

class ItensSolicitacaoImport implements ToModel, WithHeadingRow
{    
    private $solicitacao;

    public function __construct($solicitacao)
    {
        $this->solicitacao = $solicitacao;
    }

    public function model(array $row)
    {
        return new SolicitacaoItemTemp([
			'si_solicitacao_id'  => $this->solicitacao->solicitacao_id,
            'si_item' => formatoId($row['item'], 3),
            'si_objeto'  => $row['objeto'],
            'si_unidade'  => $row['unidade'],
            'si_marca'  => $row['marca'],
            'si_modelo'  => $row['modelo'],
            'si_quantidade'  => $row['quantidade']
        ]);
    }
}
