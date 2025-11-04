<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\UnidadeOrcamentaria;
use App\Models\Processo;
use App\Models\Orgao;

class UnidadeOrcamentariaController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Unidade Orcamentaria|Adicionar Unidade Orcamentaria|Exibir Unidade Orcamentaria|Editar Unidade Orcamentaria|Deletar Unidade Orcamentaria', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Unidade Orcamentaria', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Unidade Orcamentaria', ['only' => ['show']]);
        $this->middleware('permission:Editar Unidade Orcamentaria', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Unidade Orcamentaria', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('unidades_orcamentaria.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao)
    {
        return view('unidades_orcamentaria.create', [
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        $validator = Validator::make($request->all(), [
            'unidade_orcamentaria_orgao_id' => 'required',
            'unidade_orcamentaria_codigo' => 'required',
            'unidade_orcamentaria_nome' => 'required'
        ], $unidade_orcamentaria->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(UnidadeOrcamentaria::where('unidade_orcamentaria_orgao_id', $request->unidade_orcamentaria_orgao_id)->where('unidade_orcamentaria_codigo', $request->unidade_orcamentaria_codigo)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['unidade_orcamentaria_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(UnidadeOrcamentaria::where('unidade_orcamentaria_orgao_id', $request->unidade_orcamentaria_orgao_id)->where('unidade_orcamentaria_nome', $request->unidade_orcamentaria_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Esta unidade orçamentária já está em uso.')
                ->withErrors(['unidade_orcamentaria_nome' => 'Esta unidade orçamentária já está em uso.'])
                ->withInput();
        }

        $unidade_orcamentaria->unidade_orcamentaria_orgao_id = $request->unidade_orcamentaria_orgao_id;
        $unidade_orcamentaria->unidade_orcamentaria_codigo = $request->unidade_orcamentaria_codigo;
        $unidade_orcamentaria->unidade_orcamentaria_nome = $request->unidade_orcamentaria_nome;
        $unidade_orcamentaria->created_user_id = auth()->user()->id;
        $unidade_orcamentaria->save();

        if($unidade_orcamentaria){
            Log::gerar_log('atividades', 'Cadastro de unidade orçamentaria '.$unidade_orcamentaria->unidade_orcamentaria_nome.', com ID #'.formatoId($unidade_orcamentaria->unidade_orcamentaria_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('unidades_orcamentaria.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(UnidadeOrcamentaria $unidade_orcamentaria)
    {
        if(!$this->authorize('show', $unidade_orcamentaria)) {
            return abort(403);
        }

        return view('unidades_orcamentaria.show', [
            'unidade_orcamentaria' => $unidade_orcamentaria
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(UnidadeOrcamentaria $unidade_orcamentaria, Orgao $orgao)
    {
        if(!$this->authorize('update', $unidade_orcamentaria)) {
            return abort(403);
        }

        return view('unidades_orcamentaria.edit', [
            'unidade_orcamentaria' => $unidade_orcamentaria,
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
    public function update(Request $request, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        if(!$this->authorize('update', $unidade_orcamentaria)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'unidade_orcamentaria_orgao_id' => 'required',
            'unidade_orcamentaria_codigo' => 'required',
            'unidade_orcamentaria_nome' => 'required'
        ], $unidade_orcamentaria->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(UnidadeOrcamentaria::where('unidade_orcamentaria_orgao_id', $request->unidade_orcamentaria_orgao_id)->where('unidade_orcamentaria_codigo', $request->unidade_orcamentaria_codigo)->where('unidade_orcamentaria_id', '!=', $unidade_orcamentaria->unidade_orcamentaria_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['unidade_orcamentaria_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(UnidadeOrcamentaria::where('unidade_orcamentaria_orgao_id', $request->unidade_orcamentaria_orgao_id)->where('unidade_orcamentaria_nome', $request->unidade_orcamentaria_nome)->where('unidade_orcamentaria_id', '!=', $unidade_orcamentaria->unidade_orcamentaria_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Esta unidade orçamentária já está em uso.')
                ->withErrors(['unidade_orcamentaria_nome' => 'Esta unidade orçamentária já está em uso.'])
                ->withInput();
        }

        $unidade_orcamentaria->unidade_orcamentaria_orgao_id = $request->unidade_orcamentaria_orgao_id;
        $unidade_orcamentaria->unidade_orcamentaria_codigo = $request->unidade_orcamentaria_codigo;
        $unidade_orcamentaria->unidade_orcamentaria_nome = $request->unidade_orcamentaria_nome;
        $unidade_orcamentaria->unidade_orcamentaria_status = $request->unidade_orcamentaria_status;
        $unidade_orcamentaria->updated_user_id = auth()->user()->id;
        $unidade_orcamentaria->save();

        if($unidade_orcamentaria){
            Log::gerar_log('atividades', 'Alteração de unidade orçamentaria '.$unidade_orcamentaria->unidade_orcamentaria_nome.', com ID #'.formatoId($unidade_orcamentaria->unidade_orcamentaria_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('unidades_orcamentaria.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(UnidadeOrcamentaria $unidade_orcamentaria)
    {
        if(!$this->authorize('delete', $unidade_orcamentaria)) {
            return abort(403);
        }
        
        if(Processo::where('processo_unidade_orc_id', $unidade_orcamentaria->unidade_orcamentaria_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('unidades_orcamentaria.index');
        }

        if($unidade_orcamentaria->delete()){
            Log::gerar_log('atividades', 'Exclusão de unidade orçamentaria '.$unidade_orcamentaria->unidade_orcamentaria_nome.', com ID #'.formatoId($unidade_orcamentaria->unidade_orcamentaria_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('unidades_orcamentaria.index');
    }
}
