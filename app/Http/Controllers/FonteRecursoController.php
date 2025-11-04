<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\FonteRecurso;
use App\Models\Orgao;
use App\Models\Solicitacao;

class FonteRecursoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Fonte de Recurso|Adicionar Fonte de Recurso|Exibir Fonte de Recurso|Editar Fonte de Recurso|Deletar Fonte de Recurso', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Fonte de Recurso', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Fonte de Recurso', ['only' => ['show']]);
        $this->middleware('permission:Editar Fonte de Recurso', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Fonte de Recurso', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('fontes_recurso.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao)
    {
        return view('fontes_recurso.create', [
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, FonteRecurso $fonte_recurso)
    {
        $validator = Validator::make($request->all(), [
            'fonte_recurso_nome' => 'required',
            'fonte_recurso_orgao_id' => 'required'
        ], $fonte_recurso->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(FonteRecurso::where('fonte_recurso_orgao_id', $request->fonte_recurso_orgao_id)->where('fonte_recurso_nome', $request->fonte_recurso_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Esta fonte de recurso já está em uso.')
                ->withErrors(['fonte_recurso_nome' => 'Esta fonte de recurso já está em uso.'])
                ->withInput();
        }

        $fonte_recurso->fonte_recurso_orgao_id = $request->fonte_recurso_orgao_id;
        $fonte_recurso->fonte_recurso_nome = $request->fonte_recurso_nome;
        $fonte_recurso->created_user_id = auth()->user()->id;
        $fonte_recurso->save();

        if($fonte_recurso){
            Log::gerar_log('atividades', 'Cadastro de fonte de recurso '.$fonte_recurso->fonte_recurso_nome.', com ID #'.formatoId($fonte_recurso->fonte_recurso_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('fontes_recurso.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(FonteRecurso $fonte_recurso)
    {
        if(!$this->authorize('show', $fonte_recurso)) {
            return abort(403);
        }

        return view('fontes_recurso.show', [
            'fonte_recurso' => $fonte_recurso
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(FonteRecurso $fonte_recurso, Orgao $orgao)
    {
        if(!$this->authorize('update', $fonte_recurso)) {
            return abort(403);
        }

        return view('fontes_recurso.edit', [
            'fonte_recurso' => $fonte_recurso,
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
    public function update(Request $request, FonteRecurso $fonte_recurso)
    {
        if(!$this->authorize('update', $fonte_recurso)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'fonte_recurso_nome' => 'required',
            'fonte_recurso_orgao_id' => 'required'
        ], $fonte_recurso->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(FonteRecurso::where('fonte_recurso_orgao_id', $request->fonte_recurso_orgao_id)->where('fonte_recurso_nome', $request->fonte_recurso_nome)->where('fonte_recurso_id', '!=', $fonte_recurso->fonte_recurso_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Esta fonte de recurso já está em uso.')
                ->withErrors(['fonte_recurso_nome' => 'Esta fonte de recurso já está em uso.'])
                ->withInput();
        }

        $fonte_recurso->fonte_recurso_orgao_id = $request->fonte_recurso_orgao_id;
        $fonte_recurso->fonte_recurso_nome = $request->fonte_recurso_nome;
        $fonte_recurso->fonte_recurso_status = $request->fonte_recurso_status;
        $fonte_recurso->updated_user_id = auth()->user()->id;
        $fonte_recurso->save();

        if($fonte_recurso){
            Log::gerar_log('atividades', 'Alteração de fonte de recurso '.$fonte_recurso->fonte_recurso_nome.', com ID #'.formatoId($fonte_recurso->fonte_recurso_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('fontes_recurso.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(FonteRecurso $fonte_recurso)
    {
        if(!$this->authorize('delete', $fonte_recurso)) {
            return abort(403);
        }

        if(Solicitacao::where('solicitacao_fonte_recurso_id', $fonte_recurso->fonte_recurso_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('fontes_recurso.index');
        }

        if($fonte_recurso->delete()){
            Log::gerar_log('atividades', 'Exclusão de fonte de recurso '.$fonte_recurso->fonte_recurso_nome.', com ID #'.formatoId($fonte_recurso->fonte_recurso_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('fontes_recurso.index');
    }
}
