<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Programa;
use App\Models\Processo;
use App\Models\Orgao;

class ProgramaController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Programa|Adicionar Programa|Exibir Programa|Editar Programa|Deletar Programa', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Programa', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Programa', ['only' => ['show']]);
        $this->middleware('permission:Editar Programa', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Programa', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('programas.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Orgao $orgao)
    {
        return view('programas.create', [
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Programa $programa)
    {
        $validator = Validator::make($request->all(), [
            'programa_orgao_id' => 'required',
            'programa_codigo' => 'required',
            'programa_nome' => 'required'
        ], $programa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(Programa::where('programa_orgao_id', $request->programa_orgao_id)->where('programa_codigo', $request->programa_codigo)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['programa_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(Programa::where('programa_orgao_id', $request->programa_orgao_id)->where('programa_nome', $request->programa_nome)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este programa já está em uso.')
                ->withErrors(['programa_nome' => 'Este programa já está em uso.'])
                ->withInput();
        }

        $programa->programa_orgao_id = $request->programa_orgao_id;
        $programa->programa_codigo = $request->programa_codigo;
        $programa->programa_nome = $request->programa_nome;
        $programa->created_user_id = auth()->user()->id;
        $programa->save();

        if($programa){
            Log::gerar_log('atividades', 'Cadastro de programa '.$programa->programa_nome.', com ID #'.formatoId($programa->programa_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('programas.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Programa $programa)
    {
        if(!$this->authorize('show', $programa)) {
            return abort(403);
        }

        return view('programas.show', [
            'programa' => $programa
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Programa $programa, Orgao $orgao)
    {
        if(!$this->authorize('update', $programa)) {
            return abort(403);
        }

        return view('programas.edit', [
            'programa' => $programa,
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
    public function update(Request $request, Programa $programa)
    {
        if(!$this->authorize('update', $programa)) {
            return abort(403);
        }

        $validator = Validator::make($request->all(), [
            'programa_orgao_id' => 'required',
            'programa_codigo' => 'required',
            'programa_nome' => 'required'
        ], $programa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        if(Programa::where('programa_orgao_id', $request->programa_orgao_id)->where('programa_codigo', $request->programa_codigo)->where('programa_id', '!=', $programa->programa_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este código já está em uso.')
                ->withErrors(['programa_codigo' => 'Este código já está em uso.'])
                ->withInput();
        }

        if(Programa::where('programa_orgao_id', $request->programa_orgao_id)->where('programa_nome', $request->programa_nome)->where('programa_id', '!=', $programa->programa_id)->exists()){
            return redirect()->back()
                ->with('toast_error', 'Este programa já está em uso.')
                ->withErrors(['programa_nome' => 'Este programa já está em uso.'])
                ->withInput();
        }

        $programa->programa_orgao_id = $request->programa_orgao_id;
        $programa->programa_codigo = $request->programa_codigo;
        $programa->programa_nome = $request->programa_nome;
        $programa->programa_status = $request->programa_status;
        $programa->updated_user_id = auth()->user()->id;
        $programa->save();

        if($programa){
            Log::gerar_log('atividades', 'Alteração de programa '.$programa->programa_nome.', com ID #'.formatoId($programa->programa_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('programas.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Programa $programa)
    {
        if(!$this->authorize('delete', $programa)) {
            return abort(403);
        }
        
        if(Processo::where('processo_programa_id', $programa->programa_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('programas.index');
        }
        
        if($programa->delete()){
            Log::gerar_log('atividades', 'Exclusão de programa '.$programa->programa_nome.', com ID #'.formatoId($programa->programa_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('programas.index');
    }
}
