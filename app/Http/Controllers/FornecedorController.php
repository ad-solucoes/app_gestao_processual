<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\Fornecedor;
use App\Models\Licitacao;
use App\Models\Solicitacao;

class FornecedorController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Fornecedor|Adicionar Fornecedor|Exibir Fornecedor|Editar Fornecedor|Deletar Fornecedor', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Fornecedor', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Fornecedor', ['only' => ['show']]);
        $this->middleware('permission:Editar Fornecedor', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Fornecedor', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('fornecedores.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('fornecedores.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Fornecedor $fornecedor)
    {
        $rules = [];

        if($request->fornecedor_tipo_pessoa == 'fisica'){
            $rules += [
                'fornecedor_nome' => 'required',
                'fornecedor_tipo_pessoa' => 'required',
                'fornecedor_documento_cpf' => 'required|cpf|unique:fornecedores',
                'fornecedor_endereco' => 'required',
                'fornecedor_email' => 'nullable|email'
            ];
        }else{
            $rules += [
                'fornecedor_nome' => 'required',
                'fornecedor_tipo_pessoa' => 'required',
                'fornecedor_documento_cnpj' => 'required|cnpj|unique:fornecedores',
                'fornecedor_endereco' => 'required',
                'fornecedor_email' => 'nullable|email'
            ];
        }

        $validator = Validator::make($request->all(), $rules, $fornecedor->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $fornecedor->fornecedor_nome = $request->fornecedor_nome;
        $fornecedor->fornecedor_tipo_pessoa = $request->fornecedor_tipo_pessoa;
        if($request->fornecedor_tipo_pessoa == 'fisica'){
            $fornecedor->fornecedor_documento_cpf = $request->fornecedor_documento_cpf;
            $fornecedor->fornecedor_documento_cnpj = NULL;
        }else{
            $fornecedor->fornecedor_documento_cpf = NULL;
            $fornecedor->fornecedor_documento_cnpj = $request->fornecedor_documento_cnpj;
        }        
        $fornecedor->fornecedor_endereco = $request->fornecedor_endereco;
        $fornecedor->fornecedor_contato = $request->fornecedor_contato;
        $fornecedor->fornecedor_email = $request->fornecedor_email;
        $fornecedor->created_user_id = auth()->user()->id;
        $fornecedor->save();

        if($fornecedor){
            Log::gerar_log('atividades', 'Cadastro de fornecedor '.$fornecedor->fornecedor_nome.', com ID #'.formatoId($fornecedor->fornecedor_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('fornecedores.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Fornecedor $fornecedor)
    {
        return view('fornecedores.show', [
            'fornecedor' => $fornecedor
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Fornecedor $fornecedor)
    {
        return view('fornecedores.edit', [
            'fornecedor' => $fornecedor
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Fornecedor $fornecedor)
    {
        $rules = [];

        if($request->fornecedor_tipo_pessoa == 'fisica'){
            $rules += [
                'fornecedor_nome' => 'required',
                'fornecedor_tipo_pessoa' => 'required',
                'fornecedor_documento_cpf' => 'required|cpf|unique:fornecedores,fornecedor_documento_cpf,'.$fornecedor->fornecedor_id.',fornecedor_id',
                'fornecedor_endereco' => 'required',
                'fornecedor_email' => 'nullable|email'
            ];
        }else{
            $rules += [
                'fornecedor_nome' => 'required',
                'fornecedor_tipo_pessoa' => 'required',
                'fornecedor_documento_cnpj' => 'required|cnpj|unique:fornecedores,fornecedor_documento_cnpj,'.$fornecedor->fornecedor_id.',fornecedor_id',
                'fornecedor_endereco' => 'required',
                'fornecedor_email' => 'nullable|email'
            ];
        }

        $validator = Validator::make($request->all(), $rules, $fornecedor->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $fornecedor->fornecedor_nome = $request->fornecedor_nome;
        $fornecedor->fornecedor_tipo_pessoa = $request->fornecedor_tipo_pessoa;
        if($request->fornecedor_tipo_pessoa == 'fisica'){
            $fornecedor->fornecedor_documento_cpf = $request->fornecedor_documento_cpf;
            $fornecedor->fornecedor_documento_cnpj = NULL;
        }else{
            $fornecedor->fornecedor_documento_cpf = NULL;
            $fornecedor->fornecedor_documento_cnpj = $request->fornecedor_documento_cnpj;
        }
        $fornecedor->fornecedor_endereco = $request->fornecedor_endereco;
        $fornecedor->fornecedor_contato = $request->fornecedor_contato;
        $fornecedor->fornecedor_email = $request->fornecedor_email;
        $fornecedor->fornecedor_status = $request->fornecedor_status;
        $fornecedor->updated_user_id = auth()->user()->id;
        $fornecedor->save();

        if($fornecedor){
            Log::gerar_log('atividades', 'Alteração de fornecedor '.$fornecedor->fornecedor_nome.', com ID #'.formatoId($fornecedor->fornecedor_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('fornecedores.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Fornecedor $fornecedor)
    {
        if(Licitacao::where('licitacao_fornecedor_id', $fornecedor->fornecedor_id)->exists() or Solicitacao::where('solicitacao_fornecedor_id', $fornecedor->fornecedor_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('fornecedores.index');
        }

        if($fornecedor->delete()){
            Log::gerar_log('atividades', 'Exclusão de fornecedor '.$fornecedor->fornecedor_nome.', com ID #'.formatoId($fornecedor->fornecedor_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('fornecedores.index');
    }
}
