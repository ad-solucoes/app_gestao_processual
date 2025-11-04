<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Assunto;
use App\Models\AgrupamentoAssunto;
use App\Models\Orgao;

class AssuntoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Assunto|Adicionar Assunto|Exibir Assunto|Editar Assunto|Deletar Assunto', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Assunto', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Assunto', ['only' => ['show']]);
        $this->middleware('permission:Editar Assunto', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Assunto', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('assuntos.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(AgrupamentoAssunto $agrupamento_assunto, Orgao $orgao)
    {
        return view('assuntos.create', [
            'agrupamentos_assunto' => $agrupamento_assunto->where('agrupamento_assunto_status', 1)->orderBy('agrupamento_assunto_nome')->get(),
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Assunto $assunto)
    {
        $validator = Validator::make($request->all(), [
            'assunto_agrupamento_id' => 'required',
            'assunto_nome' => 'required',
            'assunto_orgao_id' => 'required'
        ], $assunto->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(Assunto::where('assunto_agrupamento_id', $request->assunto_agrupamento_id)->where('assunto_orgao_id', $request->assunto_orgao_id)->where('assunto_nome', $request->assunto_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este assunto já está em uso.')
                ->withErrors(['assunto_nome' => 'Este assunto já está em uso.'])
                ->withInput();
        }

        $assunto->assunto_agrupamento_id = $request->assunto_agrupamento_id;
        $assunto->assunto_orgao_id = $request->assunto_orgao_id;
        $assunto->assunto_nome = $request->assunto_nome;
        $assunto->created_user_id = auth()->user()->id;
        $assunto->save();

        if($assunto){
            Log::gerar_log('atividades', 'Cadastro de assunto '.$assunto->assunto_nome.', com ID #'.formatoId($assunto->assunto_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('assuntos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Assunto $assunto)
    {
        if(!$this->authorize('show', $assunto)) {
            return abort(403);
        }

        return view('assuntos.show', [
            'assunto' => $assunto
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Assunto $assunto, AgrupamentoAssunto $agrupamento_assunto, Orgao $orgao)
    {
        if(!$this->authorize('update', $assunto)) {
            return abort(403);
        }

        return view('assuntos.edit', [
            'assunto' => $assunto,
            'agrupamentos_assunto' => $agrupamento_assunto->where('agrupamento_assunto_status', 1)->orderBy('agrupamento_assunto_nome')->get(),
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
    public function update(Request $request, Assunto $assunto)
    {
        if(!$this->authorize('update', $assunto)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'assunto_agrupamento_id' => 'required',
            'assunto_nome' => 'required',
            'assunto_orgao_id' => 'required'
        ], $assunto->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(Assunto::where('assunto_agrupamento_id', $request->assunto_agrupamento_id)->where('assunto_orgao_id', $request->assunto_orgao_id)->where('assunto_nome', $request->assunto_nome)->where('assunto_id', '!=', $assunto->assunto_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este assunto já está em uso.')
                ->withErrors(['assunto_nome' => 'Este assunto já está em uso.'])
                ->withInput();
        }

        $assunto->assunto_agrupamento_id = $request->assunto_agrupamento_id;
        $assunto->assunto_orgao_id = $request->assunto_orgao_id;
        $assunto->assunto_nome = $request->assunto_nome;
        $assunto->assunto_status = $request->assunto_status;
        $assunto->updated_user_id = auth()->user()->id;
        $assunto->save();

        if($assunto){
            Log::gerar_log('atividades', 'Alteração de assunto '.$assunto->assunto_nome.', com ID #'.formatoId($assunto->assunto_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('assuntos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Assunto $assunto)
    {
        if(!$this->authorize('delete', $assunto)) {
            return abort(403);
        }

        if($assunto->delete()){
            Log::gerar_log('atividades', 'Exclusão de assunto '.$assunto->assunto_nome.', com ID #'.formatoId($assunto->assunto_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('assuntos.index');
    }
}
