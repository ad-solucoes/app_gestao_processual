<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Licitacao;
use App\Models\LicitacaoItemTemp;

class LicitacaoItemTempController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Item Temp de Licitacao|Adicionar Item Temp de Licitacao|Exibir Item Temp de Licitacao|Editar Item Temp de Licitacao|Deletar Item Temp de Licitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Item Temp de Licitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Item Temp de Licitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Item Temp de Licitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Item Temp de Licitacao', ['only' => ['destroy']]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Licitacao $licitacao, LicitacaoItemTemp $temp)
    {
        return view('licitacoes.temps.show', [
            'licitacao' => $licitacao,
            'temp' => $temp
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Licitacao $licitacao, LicitacaoItemTemp $temp)
    {
        return view('licitacoes.temps.edit', [
            'licitacao' => $licitacao,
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
    public function update(Request $request, Licitacao $licitacao, LicitacaoItemTemp $temp)
    {
        $validator = Validator::make($request->all(), [
            'li_item' => 'required',
            'li_objeto' => 'required',
            'li_quantidade' => 'required',
            'li_valor_unitario' => 'required'
        ], $temp->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $temp->li_licitacao_id = $licitacao->licitacao_id;
        $temp->li_item = $request->li_item;
        $temp->li_objeto = $request->li_objeto;
        $temp->li_unidade = $request->li_unidade;
        $temp->li_marca = $request->li_marca;
        $temp->li_modelo = $request->li_modelo;
        $temp->li_quantidade = $request->li_quantidade;
        $temp->li_valor_unitario = converteValor($request->li_valor_unitario);
        $temp->updated_user_id = auth()->user()->id;
        $temp->save();

        if($temp){
            Log::gerar_log('atividades', 'Alteração de item de importação da licitação '.$temp->licitacao->licitacao_numero.', com ID #'.formatoId($temp->li_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Licitacao $licitacao, LicitacaoItemTemp $temp)
    {
        if($temp->delete()){
            Log::gerar_log('atividades', 'Exclusão de item de licitação '.$temp->licitacao->licitacao_numero.', com ID #'.formatoId($temp->li_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]);
    }
}
