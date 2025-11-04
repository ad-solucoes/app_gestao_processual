<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Licitacao;
use App\Models\Solicitacao;

class AjaxDataController extends Controller
{
    public function fornecedores_licitacoes(Request $request)
    {
        $registros = Licitacao::where('licitacao_fornecedor_id', $request->id)
            ->where('licitacao_status', 1)
            ->orderBy('licitacao_data_inicio')
            ->get();

        $data = '<option value="">Selecione...</option>';
        foreach ($registros as $key => $value) {
            $data .= '<option value="'.$value->licitacao_id.'">'.formatoData($value->licitacao_data_inicio).' - '.$value->licitacao_numero.' ['.$value->fornecedor->fornecedor_nome.']</option>';
        }

        return $data;
    }

    public function solicitacao_single(Request $request)
    {
        $solicitacao = Solicitacao::where('solicitacao_id', $request->id)
            ->first();

        if($solicitacao){
            if($solicitacao->solicitacao_tipo == '1' or $solicitacao->solicitacao_tipo == '2'){
                if($solicitacao->solicitacao_licitado != 1){
                    return 'tela1';
                }else{
                    return 'tela2';
                }
            }else{
                return 'tela3';
            }
        }else{
            return false;
        }
    }
}