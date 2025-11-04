<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\ElementoDespesa;
use App\Models\Processo;

class ElementoDespesaController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Elemento de Despesa|Adicionar Elemento de Despesa|Exibir Elemento de Despesa|Editar Elemento de Despesa|Deletar Elemento de Despesa', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Elemento de Despesa', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Elemento de Despesa', ['only' => ['show']]);
        $this->middleware('permission:Editar Elemento de Despesa', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Elemento de Despesa', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('elementos_despesa.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('elementos_despesa.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, ElementoDespesa $elemento_despesa)
    {
        $validator = Validator::make($request->all(), [
            'elemento_despesa_codigo' => 'required|unique:elementos_despesa',
            'elemento_despesa_nome' => 'required|unique:elementos_despesa'
        ], $elemento_despesa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $elemento_despesa->elemento_despesa_codigo = $request->elemento_despesa_codigo;
        $elemento_despesa->elemento_despesa_nome = $request->elemento_despesa_nome;
        $elemento_despesa->created_user_id = auth()->user()->id;
        $elemento_despesa->save();

        if($elemento_despesa){
            Log::gerar_log('atividades', 'Cadastro de elemento de despesa '.$elemento_despesa->elemento_despesa_nome.', com ID #'.formatoId($elemento_despesa->elemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('elementos_despesa.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(ElementoDespesa $elemento_despesa)
    {
        return view('elementos_despesa.show', [
            'elemento_despesa' => $elemento_despesa
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ElementoDespesa $elemento_despesa)
    {
        return view('elementos_despesa.edit', [
            'elemento_despesa' => $elemento_despesa
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ElementoDespesa $elemento_despesa)
    {
        $validator = Validator::make($request->all(), [
            'elemento_despesa_codigo' => 'required|unique:elementos_despesa,elemento_despesa_codigo,'.$elemento_despesa->elemento_despesa_id.',elemento_despesa_id',
            'elemento_despesa_nome' => 'required|unique:elementos_despesa,elemento_despesa_nome,'.$elemento_despesa->elemento_despesa_id.',elemento_despesa_id'
        ], $elemento_despesa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $elemento_despesa->elemento_despesa_codigo = $request->elemento_despesa_codigo;
        $elemento_despesa->elemento_despesa_nome = $request->elemento_despesa_nome;
        $elemento_despesa->elemento_despesa_status = $request->elemento_despesa_status;
        $elemento_despesa->updated_user_id = auth()->user()->id;
        $elemento_despesa->save();

        if($elemento_despesa){
            Log::gerar_log('atividades', 'Alteração de elemento de despesa '.$elemento_despesa->elemento_despesa_nome.', com ID #'.formatoId($elemento_despesa->elemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('elementos_despesa.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ElementoDespesa $elemento_despesa)
    {
        if(Processo::where('processo_elemento_desp_id', $elemento_despesa->elemento_despesa_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('elementos_despesa.index');
        }

        if($elemento_despesa->delete()){
            Log::gerar_log('atividades', 'Exclusão de elemento de despesa '.$elemento_despesa->elemento_despesa_nome.', com ID #'.formatoId($elemento_despesa->elemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('elementos_despesa.index');
    }
}
