<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\EnderecoEntrega;
use App\Models\Orgao;

class EnderecoEntregaController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Endereco de Entrega|Adicionar Endereco de Entrega|Exibir Endereco de Entrega|Editar Endereco de Entrega|Deletar Endereco de Entrega', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Endereco de Entrega', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Endereco de Entrega', ['only' => ['show']]);
        $this->middleware('permission:Editar Endereco de Entrega', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Endereco de Entrega', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('enderecos_entrega.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao)
    {
        return view('enderecos_entrega.create', [
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, EnderecoEntrega $endereco_entrega)
    {
        $validator = Validator::make($request->all(), [
            'endereco_entrega_nome' => 'required',
            'endereco_entrega_orgao_id' => 'required'
        ], $endereco_entrega->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(EnderecoEntrega::where('endereco_entrega_orgao_id', $request->endereco_entrega_orgao_id)->where('endereco_entrega_nome', $request->endereco_entrega_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este endereço de entrega já está em uso.')
                ->withErrors(['endereco_entrega_nome' => 'Este endereço de entrega já está em uso.'])
                ->withInput();
        }

        if($request->endereco_entrega_padrao){
            EnderecoEntrega::where('endereco_entrega_padrao', 1)->update([
                'endereco_entrega_padrao' => 0
            ]);
        }

        $endereco_entrega->endereco_entrega_orgao_id = $request->endereco_entrega_orgao_id;
        $endereco_entrega->endereco_entrega_nome = $request->endereco_entrega_nome;
        if($request->endereco_entrega_padrao){
            $endereco_entrega->endereco_entrega_padrao = 1;
        } 
        $endereco_entrega->created_user_id = auth()->user()->id;
        $endereco_entrega->save();

        if($endereco_entrega){
            Log::gerar_log('atividades', 'Cadastro de endereço de entrega '.$endereco_entrega->endereco_entrega_nome.', com ID #'.formatoId($endereco_entrega->endereco_entrega_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('enderecos_entrega.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(EnderecoEntrega $endereco_entrega)
    {
        if(!$this->authorize('show', $endereco_entrega)) {
            return abort(403);
        }

        return view('enderecos_entrega.show', [
            'endereco_entrega' => $endereco_entrega
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(EnderecoEntrega $endereco_entrega, Orgao $orgao)
    {
        if(!$this->authorize('update', $endereco_entrega)) {
            return abort(403);
        }

        return view('enderecos_entrega.edit', [
            'endereco_entrega' => $endereco_entrega,
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EnderecoEntrega $endereco_entrega)
    {
        if(!$this->authorize('update', $endereco_entrega)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'endereco_entrega_nome' => 'required',
            'endereco_entrega_orgao_id' => 'required'
        ], $endereco_entrega->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(EnderecoEntrega::where('endereco_entrega_orgao_id', $request->endereco_entrega_orgao_id)->where('endereco_entrega_nome', $request->endereco_entrega_nome)->where('endereco_entrega_id', '!=', $endereco_entrega->endereco_entrega_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este endereço de entrega já está em uso.')
                ->withErrors(['endereco_entrega_nome' => 'Este endereço de entrega já está em uso.'])
                ->withInput();
        }

        if($request->endereco_entrega_padrao){
            EnderecoEntrega::where('endereco_entrega_padrao', 1)->where('endereco_entrega_id', '!=', $endereco_entrega->endereco_entrega_id)->update([
                'endereco_entrega_padrao' => 0
            ]);
        }

        $endereco_entrega->endereco_entrega_orgao_id = $request->endereco_entrega_orgao_id;
        $endereco_entrega->endereco_entrega_nome = $request->endereco_entrega_nome;
        if($request->endereco_entrega_padrao){
            $endereco_entrega->endereco_entrega_padrao = 1;
        } 
        $endereco_entrega->endereco_entrega_status = $request->endereco_entrega_status;
        $endereco_entrega->updated_user_id = auth()->user()->id;
        $endereco_entrega->save();

        if($endereco_entrega){
            Log::gerar_log('atividades', 'Alteração de endereço de entrega '.$endereco_entrega->endereco_entrega_nome.', com ID #'.formatoId($endereco_entrega->endereco_entrega_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('enderecos_entrega.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(EnderecoEntrega $endereco_entrega)
    {
        if(!$this->authorize('delete', $endereco_entrega)) {
            return abort(403);
        }

        if($endereco_entrega->delete()){
            Log::gerar_log('atividades', 'Exclusão de endereço de entrega '.$endereco_entrega->endereco_entrega_nome.', com ID #'.formatoId($endereco_entrega->endereco_entrega_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('enderecos_entrega.index');
    }
}
