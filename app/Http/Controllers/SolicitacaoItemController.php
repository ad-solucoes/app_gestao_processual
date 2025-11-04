<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Solicitacao;
use App\Models\SolicitacaoItem;

class SolicitacaoItemController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Item de Solicitacao|Adicionar Item de Solicitacao|Exibir Item de Solicitacao|Editar Item de Solicitacao|Deletar Item de Solicitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Item de Solicitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Item de Solicitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Item de Solicitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Item de Solicitacao', ['only' => ['destroy']]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Solicitacao $solicitacao)
    {
        return view('solicitacoes.itens.create', [
            'solicitacao' => $solicitacao
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Solicitacao $solicitacao, SolicitacaoItem $item)
    {
        $rules = [];

        if($solicitacao->licitado == 1){
            $rules += [
                'si_item' => 'required',
                'si_objeto' => 'required',
                'si_quantidade' => 'required',
                'si_valor_unitario' => 'required'
            ];
        }else{
            $rules += [
                'si_item' => 'required',
                'si_objeto' => 'required',
                'si_quantidade' => 'required'
            ];
        }

        $validator = Validator::make($request->all(), $rules, $item->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(SolicitacaoItem::where('si_item', $request->si_item)->where('si_solicitacao_id', $solicitacao->solicitacao_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este item já está em uso.')
                ->withErrors(['si_item' => 'Este item já está em uso.'])
                ->withInput();
        }

        $item->si_solicitacao_id = $solicitacao->solicitacao_id;
        $item->si_item = formatoId($request->si_item, 3);
        $item->si_objeto = $request->si_objeto;
        $item->si_unidade = $request->si_unidade;
        $item->si_marca = $request->si_marca;
        $item->si_modelo = $request->si_modelo;
        $item->si_quantidade = $request->si_quantidade;
        if($solicitacao->solicitacao_licitado == 1){
            $item->si_valor_unitario = converteValor($request->si_valor_unitario);
        }else{
            $item->si_valor_unitario = null;
        }
        $item->created_user_id = auth()->user()->id;
        $item->save();

        if($item){
            $solicitacao->atualiza_status();

            Log::gerar_log('atividades', 'Cadastro de item de solicitação '.$item->solicitacao->solicitacao_numero.', com ID #'.formatoId($item->si_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        if($request->acao == 'novo'){
            if($solicitacao->solicitacao_licitado == 1){
                return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);
            }else{
                return redirect()->route('solicitacoes.itens.create', ['solicitacao' => $solicitacao->solicitacao_id]);
            }
        }else{
            return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Solicitacao $solicitacao, SolicitacaoItem $item)
    {
        return view('solicitacoes.itens.show', [
            'solicitacao' => $solicitacao,
            'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Solicitacao $solicitacao, SolicitacaoItem $item)
    {
        return view('solicitacoes.itens.edit', [
            'solicitacao' => $solicitacao,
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
    public function update(Request $request, Solicitacao $solicitacao, SolicitacaoItem $item)
    {
        $rules = [];

        if($solicitacao->solicitacao_licitado == 1){
            $rules += [
                'si_quantidade' => 'required'
            ];
        }else{
            $rules += [
                'si_item' => 'required',
                'si_objeto' => 'required',
                'si_quantidade' => 'required'
            ];
        }

        $validator = Validator::make($request->all(), $rules, $item->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(SolicitacaoItem::where('si_item', $request->si_item)->where('si_solicitacao_id', $solicitacao->solicitacao_id)->where('si_id', '!=', $item->si_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este item já está em uso.')
                ->withErrors(['si_item' => 'Este item já está em uso.'])
                ->withInput();
        }

        if($solicitacao->solicitacao_licitado == 1){
            $item->si_quantidade = $request->si_quantidade;
        }else{
            $item->si_solicitacao_id = $solicitacao->solicitacao_id;
            $item->si_item = formatoId($request->si_item, 3);
            $item->si_objeto = $request->si_objeto;
            $item->si_unidade = $request->si_unidade;
            $item->si_marca = $request->si_marca;
            $item->si_modelo = $request->si_modelo;
            $item->si_quantidade = $request->si_quantidade;
            if($solicitacao->solicitacao_licitado == 1){
                $item->si_valor_unitario = converteValor($request->si_valor_unitario);
            }else{
                $item->si_valor_unitario = null;
            }
        }
        $item->updated_user_id = auth()->user()->id;
        $item->save();

        if($item){
            $solicitacao->atualiza_status();

            Log::gerar_log('atividades', 'Alteração de item de solicitação '.$item->solicitacao->solicitacao_numero.', com ID #'.formatoId($item->si_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        if($request->acao == 'novo'){
            if($solicitacao->solicitacao_licitado == 1){
                return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);
            }else{
                return redirect()->route('solicitacoes.itens.create', ['solicitacao' => $solicitacao->solicitacao_id]);
            }
        }else{
            return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Solicitacao $solicitacao, SolicitacaoItem $item)
    {
        if($item->delete()){
            $solicitacao->atualiza_status();
            
            Log::gerar_log('atividades', 'Exclusão de item de solicitação '.$item->solicitacao->solicitacao_numero.', com ID #'.formatoId($item->si_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);
    }
}
