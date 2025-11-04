<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;

use App\Models\TipoDocumento;
use App\Models\Processo;
use App\Models\Solicitacao;

class TipoDocumentoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Tipo de Documento|Adicionar Tipo de Documento|Exibir Tipo de Documento|Editar Tipo de Documento|Deletar Tipo de Documento', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Tipo de Documento', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Tipo de Documento', ['only' => ['show']]);
        $this->middleware('permission:Editar Tipo de Documento', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Tipo de Documento', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('tipos_documento.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tipos_documento.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, TipoDocumento $tipo_documento)
    {
        $validator = Validator::make($request->all(), [
            'tipo_documento_nome' => 'required|unique:tipos_documento'
        ], $tipo_documento->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $tipo_documento->tipo_documento_nome = $request->tipo_documento_nome;
        $tipo_documento->created_user_id = auth()->user()->id;
        $tipo_documento->save();

        if($tipo_documento){
            Log::gerar_log('atividades', 'Cadastro de tipo de documento '.$tipo_documento->tipo_documento_nome.', com ID #'.formatoId($tipo_documento->tipo_documento_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('tipos_documento.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(TipoDocumento $tipo_documento)
    {
        return view('tipos_documento.show', [
            'tipo_documento' => $tipo_documento
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(TipoDocumento $tipo_documento)
    {
        return view('tipos_documento.edit', [
            'tipo_documento' => $tipo_documento
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TipoDocumento $tipo_documento)
    {
        $validator = Validator::make($request->all(), [
            'tipo_documento_nome' => 'required|unique:tipos_documento,tipo_documento_nome,'.$tipo_documento->tipo_documento_id.',tipo_documento_id'
        ], $tipo_documento->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $tipo_documento->tipo_documento_nome = $request->tipo_documento_nome;
        $tipo_documento->tipo_documento_status = $request->tipo_documento_status;
        $tipo_documento->updated_user_id = auth()->user()->id;
        $tipo_documento->save();

        if($tipo_documento){
            Log::gerar_log('atividades', 'Alteração de tipo de documento '.$tipo_documento->tipo_documento_nome.', com ID #'.formatoId($tipo_documento->tipo_documento_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('tipos_documento.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(TipoDocumento $tipo_documento)
    {
        if(Processo::where('processo_tipo_documento_id', $tipo_documento->tipo_documento_id)->exists() or Solicitacao::where('solicitacao_tipo_documento_id', $tipo_documento->tipo_documento_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('tipos_documento.index');
        }

        if($tipo_documento->delete()){
            Log::gerar_log('atividades', 'Exclusão de tipo de documento '.$tipo_documento->tipo_documento_nome.', com ID #'.formatoId($tipo_documento->tipo_documento_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('tipos_documento.index');
    }
}
