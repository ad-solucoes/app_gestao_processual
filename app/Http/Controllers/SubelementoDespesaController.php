<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\SubelementoDespesa;
use App\Models\Processo;

class SubelementoDespesaController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Subelemento de Despesa|Adicionar Subelemento de Despesa|Exibir Subelemento de Despesa|Editar Subelemento de Despesa|Deletar Subelemento de Despesa', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Subelemento de Despesa', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Subelemento de Despesa', ['only' => ['show']]);
        $this->middleware('permission:Editar Subelemento de Despesa', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Subelemento de Despesa', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('subelementos_despesa.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('subelementos_despesa.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, SubelementoDespesa $subelemento_despesa)
    {
        $validator = Validator::make($request->all(), [
            'subelemento_despesa_codigo' => 'required|unique:subelementos_despesa',
            'subelemento_despesa_nome' => 'required|unique:subelementos_despesa'
        ], $subelemento_despesa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $subelemento_despesa->subelemento_despesa_codigo = $request->subelemento_despesa_codigo;
        $subelemento_despesa->subelemento_despesa_nome = $request->subelemento_despesa_nome;
        $subelemento_despesa->created_user_id = auth()->user()->id;
        $subelemento_despesa->save();

        if($subelemento_despesa){
            Log::gerar_log('atividades', 'Cadastro de subelemento de despesa '.$subelemento_despesa->subelemento_despesa_nome.', com ID #'.formatoId($subelemento_despesa->subelemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('subelementos_despesa.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(SubelementoDespesa $subelemento_despesa)
    {
        return view('subelementos_despesa.show', [
            'subelemento_despesa' => $subelemento_despesa
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(SubelementoDespesa $subelemento_despesa)
    {
        return view('subelementos_despesa.edit', [
            'subelemento_despesa' => $subelemento_despesa
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SubelementoDespesa $subelemento_despesa)
    {
        $validator = Validator::make($request->all(), [
            'subelemento_despesa_codigo' => 'required|unique:subelementos_despesa,subelemento_despesa_codigo,'.$subelemento_despesa->subelemento_despesa_id.',subelemento_despesa_id',
            'subelemento_despesa_nome' => 'required|unique:subelementos_despesa,subelemento_despesa_nome,'.$subelemento_despesa->subelemento_despesa_id.',subelemento_despesa_id'
        ], $subelemento_despesa->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $subelemento_despesa->subelemento_despesa_codigo = $request->subelemento_despesa_codigo;
        $subelemento_despesa->subelemento_despesa_nome = $request->subelemento_despesa_nome;
        $subelemento_despesa->subelemento_despesa_status = $request->subelemento_despesa_status;
        $subelemento_despesa->updated_user_id = auth()->user()->id;
        $subelemento_despesa->save();

        if($subelemento_despesa){
            Log::gerar_log('atividades', 'Alteração de subelemento de despesa '.$subelemento_despesa->subelemento_despesa_nome.', com ID #'.formatoId($subelemento_despesa->subelemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('subelementos_despesa.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubelementoDespesa $subelemento_despesa)
    {
        if(Processo::where('processo_subelemento_desp_id', $subelemento_despesa->subelemento_despesa_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('subelementos_despesa.index');
        }
        
        if($subelemento_despesa->delete()){
            Log::gerar_log('atividades', 'Exclusão de subelemento de despesa '.$subelemento_despesa->subelemento_despesa_nome.', com ID #'.formatoId($subelemento_despesa->subelemento_despesa_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('subelementos_despesa.index');
    }
}
