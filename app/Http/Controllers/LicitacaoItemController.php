<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;
use PDF;

use App\Models\Licitacao;
use App\Models\LicitacaoItem;
use App\Models\SolicitacaoItem;

class LicitacaoItemController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Item de Licitacao|Adicionar Item de Licitacao|Exibir Item de Licitacao|Editar Item de Licitacao|Deletar Item de Licitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Item de Licitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Item de Licitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Item de Licitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Item de Licitacao', ['only' => ['destroy']]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Licitacao $licitacao)
    {
        return view('licitacoes.itens.create', [
            'licitacao' => $licitacao
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Licitacao $licitacao, LicitacaoItem $item)
    {
        $validator = Validator::make($request->all(), [
            'li_item' => 'required',
            'li_objeto' => 'required',
            'li_quantidade' => 'required',
            'li_valor_unitario' => 'required'
        ], $item->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $item->li_licitacao_id = $licitacao->licitacao_id;
        $item->li_item = $request->li_item;
        $item->li_objeto = $request->li_objeto;
        $item->li_unidade = $request->li_unidade;
        $item->li_marca = $request->li_marca;
        $item->li_modelo = $request->li_modelo;
        $item->li_quantidade = $request->li_quantidade;
        $item->li_valor_unitario = converteValor($request->li_valor_unitario);
        $item->created_user_id = auth()->user()->id;
        $item->save();

        if($item){
            Log::gerar_log('atividades', 'Cadastro de item de licitação '.$item->licitacao->licitacao_numero.', com ID #'.formatoId($item->item_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        if($request->acao == 'novo'){
            return redirect()->route('licitacoes.itens.create', ['licitacao' => $licitacao->licitacao_id]);
        }else{
            return redirect()->route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Licitacao $licitacao, LicitacaoItem $item)
    {
        return view('licitacoes.itens.show', [
            'licitacao' => $licitacao,
            'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Licitacao $licitacao, LicitacaoItem $item)
    {
        return view('licitacoes.itens.edit', [
            'licitacao' => $licitacao,
            'item' => $item
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Licitacao $licitacao, LicitacaoItem $item)
    {
        $validator = Validator::make($request->all(), [
            'li_item' => 'required',
            'li_objeto' => 'required',
            'li_quantidade' => 'required',
            'li_valor_unitario' => 'required'
        ], $item->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $item->li_licitacao_id = $licitacao->licitacao_id;
        $item->li_item = $request->li_item;
        $item->li_objeto = $request->li_objeto;
        $item->li_unidade = $request->li_unidade;
        $item->li_marca = $request->li_marca;
        $item->li_modelo = $request->li_modelo;
        $item->li_quantidade = $request->li_quantidade;
        $item->li_valor_unitario = converteValor($request->li_valor_unitario);
        $item->updated_user_id = auth()->user()->id;
        $item->save();

        if($item){
            Log::gerar_log('atividades', 'Alteração de item de licitação '.$item->licitacao->licitacao_numero.', com ID #'.formatoId($item->item_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        if($request->acao == 'novo'){
            return redirect()->route('licitacoes.itens.create', ['licitacao' => $licitacao->licitacao_id]);
        }else{
            return redirect()->route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Licitacao $licitacao, LicitacaoItem $item)
    {
        if(SolicitacaoItem::where('si_item_vinculo_id', $item->li_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]);
        }

        if($item->delete()){
            Log::gerar_log('atividades', 'Exclusão de item de licitação '.$item->licitacao->licitacao_numero.', com ID #'.formatoId($item->item_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]);
    }
}
