<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use Spatie\Permission\Models\Role as Perfil;
use Spatie\Permission\Models\Permission as Permissao;

class PerfilController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Perfil|Adicionar Perfil|Exibir Perfil|Editar Perfil|Deletar Perfil', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Perfil', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Perfil', ['only' => ['show']]);
        $this->middleware('permission:Editar Perfil', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Perfil', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Perfil $perfil)
    {
        $perfis = $perfil->get();

        return view('perfis.index', [
            'perfis' => $perfis
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('perfis.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Perfil $perfil)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles',
        ], [
            'name.required' => 'O campo "Nome do Perfil" é obrigatório',
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $perfil->name = $request->name;
        $perfil->save();

        if($perfil){
            Log::gerar_log('atividades', 'Cadastro de perfil '.$perfil->name.', com ID #'.formatoId($perfil->id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('perfis.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  Perfil $perfil
     * @return \Illuminate\Http\Response
     */
    public function show(Perfil $perfil)
    {
        return view('perfis.show', [
            'perfil' => $perfil
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  Perfil $perfil
     * @return \Illuminate\Http\Response
     */
    public function edit(Perfil $perfil)
    {
        return view('perfis.edit', [
            'perfil' => $perfil
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  Perfil $perfil
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Perfil $perfil)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name,'.$perfil->id.',id'
        ], [
            'name.required' => 'O campo "Nome do Perfil" é obrigatório',
        ]);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $perfil->name = $request->name;
        $perfil->save();

        if($perfil){
            Log::gerar_log('atividades', 'Alteração de perfil '.$perfil->name.', com ID #'.formatoId($perfil->id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('perfis.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  Perfil $perfil
     * @return \Illuminate\Http\Response
     */
    public function destroy(Perfil $perfil)
    {
        if($perfil->delete()){
            Log::gerar_log('atividades', 'Exclusão de perfil '.$perfil->name.', com ID #'.formatoId($perfil->id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('perfis.index');
    }

    public function permissoes(Perfil $perfil, Permissao $permissao)
    {
        // if(!Auth::user()->hasPermissionTo('Listar Perfil')){
        //     throw new UnauthorizedException('403', 'User does not have any of the necessary access rights.');
        // }

        $permissoes = $permissao::all();

        foreach ($permissoes as $permissao) {
            if($perfil->hasPermissionTo($permissao->name)){
                $permissao->can = true;
            }else{
                $permissao->can = false;
            }
        }

        return view('perfis.permissoes', [
            'perfil' => $perfil,
            'permissoes' => $permissoes
        ]);
    }

    public function permissoesSync(Request $request, Perfil $perfil)
    {
        // if(!Auth::user()->hasPermissionTo('Listar Perfil')){
        //     throw new UnauthorizedException('403', 'User does not have any of the necessary access rights.');
        // }

        $permissoesRequest = $request->except(['_token', '_method']);

        foreach ($permissoesRequest as $key => $value) {
            $permissoes[] = Permissao::where('id', $key)->first();
        }

        if(!empty($permissoes)){
            $perfil->syncPermissions($permissoes);
        }else{
            $perfil->syncPermissions(null);
        }

        Log::gerar_log('atividades', "Alteração de permissões do perfil: {$perfil->name}");
        toastr()->success('Atualização de permissões com sucesso!', 'SUCESSO!');

        return redirect()->route('perfis.permissoes', ['perfil' => $perfil->id]);
    }
}
