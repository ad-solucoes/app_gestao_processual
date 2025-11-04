<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Orgao;
use App\Models\Assunto;
use App\Models\EnderecoEntrega;
use App\Models\FonteRecurso;
use App\Models\Programa;
use App\Models\ProjetoAtividade;
use App\Models\UnidadeOrcamentaria;
use App\Models\User as Usuario;
use App\Models\Solicitacao;

class OrgaoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Orgao|Adicionar Orgao|Exibir Orgao|Editar Orgao|Deletar Orgao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Orgao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Orgao', ['only' => ['show']]);
        $this->middleware('permission:Editar Orgao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Orgao', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('orgaos.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('orgaos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Orgao $orgao)
    {
        $validator = Validator::make($request->all(), [
            'orgao_nome' => 'required|unique:orgaos',
            'orgao_sigla' => 'required|unique:orgaos',
            'orgao_endereco' => 'required',
            'orgao_requisitante' => 'required',
            'orgao_gestor_nome' => 'required_if:orgao_requisitante,1',
            'orgao_funcao' => 'required_if:orgao_requisitante,1',
            'orgao_portaria_numero' => 'required_if:orgao_requisitante,1'
        ], $orgao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $orgao->orgao_nome = $request->orgao_nome;
        $orgao->orgao_sigla = $request->orgao_sigla;
        $orgao->orgao_endereco = $request->orgao_endereco;
        $orgao->orgao_requisitante = $request->orgao_requisitante;
        if($request->orgao_requisitante == 1){
            $orgao->orgao_gestor_nome = $request->orgao_gestor_nome;
            $orgao->orgao_funcao = $request->orgao_funcao;
            $orgao->orgao_portaria_numero = $request->orgao_portaria_numero;
        }else{
            $orgao->orgao_gestor_nome = null;
            $orgao->orgao_funcao = null;
            $orgao->orgao_portaria_numero = null;
        }
        $orgao->created_user_id = auth()->user()->id;
        $orgao->save();

        if($orgao){
            Log::gerar_log('atividades', 'Cadastro de órgão '.$orgao->orgao_nome.', com ID #'.formatoId($orgao->orgao_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('orgaos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Orgao $orgao)
    {
        return view('orgaos.show', [
            'orgao' => $orgao
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Orgao $orgao)
    {
        return view('orgaos.edit', [
            'orgao' => $orgao
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Orgao $orgao)
    {
        $validator = Validator::make($request->all(), [
            'orgao_nome' => 'required|unique:orgaos,orgao_nome,'.$orgao->orgao_id.',orgao_id',
            'orgao_sigla' => 'required|unique:orgaos,orgao_sigla,'.$orgao->orgao_id.',orgao_id',
            'orgao_endereco' => 'required',
            'orgao_requisitante' => 'required',
            'orgao_gestor_nome' => 'required_if:orgao_requisitante,1',
            'orgao_funcao' => 'required_if:orgao_requisitante,1',
            'orgao_portaria_numero' => 'required_if:orgao_requisitante,1'
        ], $orgao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $orgao->orgao_nome = $request->orgao_nome;
        $orgao->orgao_sigla = $request->orgao_sigla;
        $orgao->orgao_endereco = $request->orgao_endereco;
        $orgao->orgao_requisitante = $request->orgao_requisitante;
        if($request->orgao_requisitante == 1){
            $orgao->orgao_gestor_nome = $request->orgao_gestor_nome;
            $orgao->orgao_funcao = $request->orgao_funcao;
            $orgao->orgao_portaria_numero = $request->orgao_portaria_numero;
        }else{
            $orgao->orgao_gestor_nome = null;
            $orgao->orgao_funcao = null;
            $orgao->orgao_portaria_numero = null;
        }
        $orgao->orgao_status = $request->orgao_status;
        $orgao->updated_user_id = auth()->user()->id;
        $orgao->save();

        if($orgao){
            Log::gerar_log('atividades', 'Alteração de órgão '.$orgao->orgao_nome.', com ID #'.formatoId($orgao->orgao_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('orgaos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Orgao $orgao)
    {
        if(Assunto::where('assunto_orgao_id', $orgao->orgao_id)->exists() or EnderecoEntrega::where('endereco_entrega_orgao_id', $orgao->orgao_id)->exists() or FonteRecurso::where('fonte_recurso_orgao_id', $orgao->orgao_id)->exists() or Programa::where('programa_orgao_id', $orgao->orgao_id)->exists() or ProjetoAtividade::where('projeto_atividade_orgao_id', $orgao->orgao_id)->exists() or UnidadeOrcamentaria::where('unidade_orcamentaria_orgao_id', $orgao->orgao_id)->exists() or Solicitacao::where('solicitacao_orgao_id', $orgao->orgao_id)->exists() or Usuario::where('orgao_id', $orgao->orgao_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');

            return redirect()->route('orgaos.index');
        }

        if($orgao->delete()){
            Log::gerar_log('atividades', 'Exclusão de órgão '.$orgao->orgao_nome.', com ID #'.formatoId($orgao->orgao_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('orgaos.index');
    }
}
