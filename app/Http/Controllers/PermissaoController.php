<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use Spatie\Permission\Models\Role as Perfil;
use Spatie\Permission\Models\Permission as Permissao;

class PermissaoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Permissao|Adicionar Permissao|Exibir Permissao|Editar Permissao|Deletar Permissao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Permissao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Permissao', ['only' => ['show']]);
        $this->middleware('permission:Editar Permissao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Permissao', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Permissao $permissao)
    {
        $permissoes = $permissao->get();

        return view('permissoes.index', [
            'permissoes' => $permissoes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('permissoes.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Permissao $permissao)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions',
        ], [
            'name.required' => 'O campo "Nome da Permissão" é obrigatório',
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $permissao->name = $request->name;
        $permissao->save();

        if($permissao){
            Log::gerar_log('atividades', 'Cadastro de permissão '.$permissao->name.', com ID #'.formatoId($permissao->id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('permissoes.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  Permissao $permissao
     * @return \Illuminate\Http\Response
     */
    public function show(Permissao $permissao)
    {
        return view('permissoes.show', [
            'permissao' => $permissao
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  Permissao $permissao
     * @return \Illuminate\Http\Response
     */
    public function edit(Permissao $permissao)
    {
        return view('permissoes.edit', [
            'permissao' => $permissao
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  Permissao $permissao
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Permissao $permissao)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name,'.$permissao->id.',id'
        ], [
            'name.required' => 'O campo "Nome da Permissão" é obrigatório',
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $permissao->name = $request->name;
        $permissao->save();

        if($permissao){
            Log::gerar_log('atividades', 'Alteração de permissão '.$permissao->name.', com ID #'.formatoId($permissao->id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('permissoes.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  Permissao $permissao
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permissao $permissao)
    {
        if($permissao->delete()){
            Log::gerar_log('atividades', 'Exclusão de permissão '.$permissao->name.', com ID #'.formatoId($permissao->id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('permissoes.index');
    }
}
