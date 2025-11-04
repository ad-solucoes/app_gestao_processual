<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Modalidade;
use App\Models\Licitacao;

class ModalidadeController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Modalidade|Adicionar Modalidade|Exibir Modalidade|Editar Modalidade|Deletar Modalidade', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Modalidade', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Modalidade', ['only' => ['show']]);
        $this->middleware('permission:Editar Modalidade', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Modalidade', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('modalidades.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('modalidades.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Modalidade $modalidade)
    {
        $validator = Validator::make($request->all(), [
            'modalidade_nome' => 'required|unique:modalidades'
        ], $modalidade->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $modalidade->modalidade_nome = $request->modalidade_nome;
        $modalidade->created_user_id = auth()->user()->id;
        $modalidade->save();

        if($modalidade){
            Log::gerar_log('atividades', 'Cadastro de modalidade '.$modalidade->modalidade_nome.', com ID #'.formatoId($modalidade->modalidade_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('modalidades.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Modalidade $modalidade)
    {
        return view('modalidades.show', [
            'modalidade' => $modalidade
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Modalidade $modalidade)
    {
        return view('modalidades.edit', [
            'modalidade' => $modalidade
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Modalidade $modalidade)
    {
        $validator = Validator::make($request->all(), [
            'modalidade_nome' => 'required|unique:modalidades,modalidade_nome,'.$modalidade->modalidade_id.',modalidade_id'
        ], $modalidade->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $modalidade->modalidade_nome = $request->modalidade_nome;
        $modalidade->modalidade_status = $request->modalidade_status;
        $modalidade->updated_user_id = auth()->user()->id;
        $modalidade->save();

        if($modalidade){
            Log::gerar_log('atividades', 'Alteração de modalidade '.$modalidade->modalidade_nome.', com ID #'.formatoId($modalidade->modalidade_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('modalidades.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Modalidade $modalidade)
    {
        if(Licitacao::where('licitacao_modalidade_id', $fornecedor->fornecedor_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('modalidades.index');
        }

        if($modalidade->delete()){
            Log::gerar_log('atividades', 'Exclusão de modalidade '.$modalidade->modalidade_nome.', com ID #'.formatoId($modalidade->modalidade_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('modalidades.index');
    }
}
