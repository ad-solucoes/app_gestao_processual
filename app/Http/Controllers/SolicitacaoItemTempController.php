<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Solicitacao;
use App\Models\SolicitacaoItemTemp;

class SolicitacaoItemTempController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Item Temp de Solicitacao|Adicionar Item Temp de Solicitacao|Exibir Item Temp de Solicitacao|Editar Item Temp de Solicitacao|Deletar Item Temp de Solicitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Item Temp de Solicitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Item Temp de Solicitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Item Temp de Solicitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Item Temp de Solicitacao', ['only' => ['destroy']]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Solicitacao $solicitacao, SolicitacaoItemTemp $temp)
    {
        return view('solicitacoes.temps.show', [
            'solicitacao' => $solicitacao,
            'temp' => $temp
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Solicitacao $solicitacao, SolicitacaoItemTemp $temp)
    {
        return view('solicitacoes.temps.edit', [
            'solicitacao' => $solicitacao,
            'temp' => $temp
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Solicitacao $solicitacao, SolicitacaoItemTemp $temp)
    {
        $validator = Validator::make($request->all(), [
            'si_item' => 'required',
            'si_objeto' => 'required',
            'si_quantidade' => 'required'
        ], $temp->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $temp->si_item = formatoId($request->si_item, 3);
        $temp->si_objeto = $request->si_objeto;
        $temp->si_unidade = $request->si_unidade;
        $temp->si_marca = $request->si_marca;
        $temp->si_modelo = $request->si_modelo;
        $temp->si_quantidade = $request->si_quantidade;
        $temp->updated_user_id = auth()->user()->id;
        $temp->save();

        if($temp){
            Log::gerar_log('atividades', 'Alteração de item de importação da solicitação '.$temp->solicitacao->solicitacao_numero.', com ID #'.formatoId($temp->si_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Solicitacao $solicitacao, SolicitacaoItemTemp $temp)
    {
        if($temp->delete()){
            Log::gerar_log('atividades', 'Exclusão de item de solicitação '.$temp->solicitacao->solicitacao_numero.', com ID #'.formatoId($temp->si_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]);
    }
}
