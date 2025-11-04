<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\LogController as Log;

use App\Models\Configuracao;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        return view('configuracoes', [
            'configuracao' => Configuracao::where('id', 1)->limit('1')->first()
        ]);
    }

    public function save(Request $request, Configuracao $configuracao)
    {
        if($request->tab == 'matriculas'){
            $validator = Validator::make($request->all(), [
                'data_inicio_matricula_renovacao' => 'required|date_format:d/m/Y',
                'data_inicio_matricula_novatos' => 'required|date_format:d/m/Y'
            ], $configuracao->messages);
        }elseif($request->tab == 'geral'){
            $validator = Validator::make($request->all(), [
                'dia_mes_limite_idade_serie' => 'required'
            ], $configuracao->messages);
        }

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $configuracao = $configuracao->where('id', 1)->limit('1')->first();

        if($request->tab == 'matriculas'){
            $configuracao->data_inicio_matricula_renovacao = converteData($request->data_inicio_matricula_renovacao);
            $configuracao->data_inicio_matricula_novatos = converteData($request->data_inicio_matricula_novatos);
        }elseif($request->tab == 'geral'){
            $configuracao->dia_mes_limite_idade_serie = $request->dia_mes_limite_idade_serie;
        }

        $configuracao->save();

        if(1 + 1){
            Log::gerar_log('atividades', 'Alteração de configurações com sucesso');
            toastr()->success('Sucesso!', 'Configurações salva com sucesso');
        }else{
            toastr()->error('Opssss!', 'Erro ao salvar configurações');
        }

        return redirect()->route('configuracoes', ['tab' => $request->tab]);
    }
}
