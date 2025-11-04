<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\ProjetoAtividade;
use App\Models\Processo;
use App\Models\Orgao;

class ProjetoAtividadeController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Projeto Atividade|Adicionar Projeto Atividade|Exibir Projeto Atividade|Editar Projeto Atividade|Deletar Projeto Atividade', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Projeto Atividade', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Projeto Atividade', ['only' => ['show']]);
        $this->middleware('permission:Editar Projeto Atividade', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Projeto Atividade', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('projetos_atividade.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao)
    {
        return view('projetos_atividade.create', [
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, ProjetoAtividade $projeto_atividade)
    {
        $validator = Validator::make($request->all(), [
            'projeto_atividade_orgao_id' => 'required',
            'projeto_atividade_codigo' => 'required',
            'projeto_atividade_nome' => 'required'
        ], $projeto_atividade->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(ProjetoAtividade::where('projeto_atividade_orgao_id', $request->projeto_atividade_orgao_id)->where('projeto_atividade_codigo', $request->projeto_atividade_codigo)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['projeto_atividade_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(ProjetoAtividade::where('projeto_atividade_orgao_id', $request->projeto_atividade_orgao_id)->where('projeto_atividade_nome', $request->projeto_atividade_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este projeto/atividade já está em uso.')
                ->withErrors(['projeto_atividade_nome' => 'Este projeto/atividade já está em uso.'])
                ->withInput();
        }

        $projeto_atividade->projeto_atividade_orgao_id = $request->projeto_atividade_orgao_id;
        $projeto_atividade->projeto_atividade_codigo = $request->projeto_atividade_codigo;
        $projeto_atividade->projeto_atividade_nome = $request->projeto_atividade_nome;
        $projeto_atividade->created_user_id = auth()->user()->id;
        $projeto_atividade->save();

        if($projeto_atividade){
            Log::gerar_log('atividades', 'Cadastro de projeto/atividade '.$projeto_atividade->projeto_atividade_nome.', com ID #'.formatoId($projeto_atividade->projeto_atividade_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('projetos_atividade.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(ProjetoAtividade $projeto_atividade)
    {
        if(!$this->authorize('show', $projeto_atividade)) {
            return abort(403);
        }

        return view('projetos_atividade.show', [
            'projeto_atividade' => $projeto_atividade
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ProjetoAtividade $projeto_atividade, Orgao $orgao)
    {
        if(!$this->authorize('update', $projeto_atividade)) {
            return abort(403);
        }

        return view('projetos_atividade.edit', [
            'projeto_atividade' => $projeto_atividade,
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
    public function update(Request $request, ProjetoAtividade $projeto_atividade)
    {
        if(!$this->authorize('update', $projeto_atividade)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'projeto_atividade_orgao_id' => 'required',
            'projeto_atividade_codigo' => 'required',
            'projeto_atividade_nome' => 'required'
        ], $projeto_atividade->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(ProjetoAtividade::where('projeto_atividade_orgao_id', $request->projeto_atividade_orgao_id)->where('projeto_atividade_codigo', $request->projeto_atividade_codigo)->where('projeto_atividade_id', '!=', $projeto_atividade->projeto_atividade_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['projeto_atividade_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(ProjetoAtividade::where('projeto_atividade_orgao_id', $request->projeto_atividade_orgao_id)->where('projeto_atividade_nome', $request->projeto_atividade_nome)->where('projeto_atividade_id', '!=', $projeto_atividade->projeto_atividade_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este projeto/atividade já está em uso.')
                ->withErrors(['projeto_atividade_nome' => 'Este projeto/atividade já está em uso.'])
                ->withInput();
        }

        $projeto_atividade->projeto_atividade_orgao_id = $request->projeto_atividade_orgao_id;
        $projeto_atividade->projeto_atividade_codigo = $request->projeto_atividade_codigo;
        $projeto_atividade->projeto_atividade_nome = $request->projeto_atividade_nome;
        $projeto_atividade->projeto_atividade_status = $request->projeto_atividade_status;
        $projeto_atividade->updated_user_id = auth()->user()->id;
        $projeto_atividade->save();

        if($projeto_atividade){
            Log::gerar_log('atividades', 'Alteração de projeto/atividade '.$projeto_atividade->projeto_atividade_nome.', com ID #'.formatoId($projeto_atividade->projeto_atividade_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('projetos_atividade.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProjetoAtividade $projeto_atividade)
    {
        if(!$this->authorize('delete', $projeto_atividade)) {
            return abort(403);
        }
        
        if(Processo::where('processo_projeto_at_id', $projeto_atividade->projeto_atividade_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('projetos_atividade.index');
        }

        if($projeto_atividade->delete()){
            Log::gerar_log('atividades', 'Exclusão de projeto/atividade '.$projeto_atividade->projeto_atividade_nome.', com ID #'.formatoId($projeto_atividade->projeto_atividade_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('projetos_atividade.index');
    }
}
