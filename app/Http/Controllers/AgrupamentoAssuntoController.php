<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\AgrupamentoAssunto;
use App\Models\Assunto;

class AgrupamentoAssuntoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Agrupamento de Assunto|Adicionar Agrupamento de Assunto|Exibir Agrupamento de Assunto|Editar Agrupamento de Assunto|Deletar Agrupamento de Assunto', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Agrupamento de Assunto', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Agrupamento de Assunto', ['only' => ['show']]);
        $this->middleware('permission:Editar Agrupamento de Assunto', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Agrupamento de Assunto', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('agrupamentos_assunto.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('agrupamentos_assunto.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, AgrupamentoAssunto $agrupamento_assunto)
    {
        $validator = Validator::make($request->all(), [
            'agrupamento_assunto_nome' => 'required|unique:agrupamentos_assunto'
        ], $agrupamento_assunto->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $agrupamento_assunto->agrupamento_assunto_nome = $request->agrupamento_assunto_nome;
        $agrupamento_assunto->created_user_id = auth()->user()->id;
        $agrupamento_assunto->save();

        if($agrupamento_assunto){
            Log::gerar_log('atividades', 'Cadastro de agrupamento de assunto '.$agrupamento_assunto->agrupamento_assunto_nome.', com ID #'.formatoId($agrupamento_assunto->agrupamento_assunto_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('agrupamentos_assunto.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(AgrupamentoAssunto $agrupamento_assunto)
    {
        return view('agrupamentos_assunto.show', [
            'agrupamento_assunto' => $agrupamento_assunto
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(AgrupamentoAssunto $agrupamento_assunto)
    {
        return view('agrupamentos_assunto.edit', [
            'agrupamento_assunto' => $agrupamento_assunto
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AgrupamentoAssunto $agrupamento_assunto)
    {
        $validator = Validator::make($request->all(), [
            'agrupamento_assunto_nome' => 'required|unique:agrupamentos_assunto,agrupamento_assunto_nome,'.$agrupamento_assunto->agrupamento_assunto_id.',agrupamento_assunto_id',
        ], $agrupamento_assunto->messages);

        if($validator->fails()){
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $agrupamento_assunto->agrupamento_assunto_nome = $request->agrupamento_assunto_nome;
        $agrupamento_assunto->agrupamento_assunto_status = $request->agrupamento_assunto_status;
        $agrupamento_assunto->updated_user_id = auth()->user()->id;
        $agrupamento_assunto->save();

        if($agrupamento_assunto){
            Log::gerar_log('atividades', 'Alteração de agrupamento de assunto '.$agrupamento_assunto->agrupamento_assunto_nome.', com ID #'.formatoId($agrupamento_assunto->agrupamento_assunto_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('agrupamentos_assunto.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AgrupamentoAssunto $agrupamento_assunto)
    {
        if(Assunto::where('assunto_agrupamento_id', $agrupamento_assunto->agrupamento_assunto_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('agrupamentos_assunto.index');
        }

        if($agrupamento_assunto->delete()){
            Log::gerar_log('atividades', 'Exclusão de agrupamento de assunto '.$agrupamento_assunto->agrupamento_assunto_nome.', com ID #'.formatoId($agrupamento_assunto->agrupamento_assunto_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('agrupamentos_assunto.index');
    }
}
