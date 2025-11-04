<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\LogController as Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Notificacao;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ItensSolicitacaoImport;
use App\Exports\ItensSolicitacaoExport;
use PDF;

use App\Models\Solicitacao;
use App\Models\SolicitacaoItem;
use App\Models\SolicitacaoItemTemp;
use App\Models\Fornecedor;
use App\Models\Orgao;
use App\Models\TipoDocumento;
use App\Models\Assunto;
use App\Models\FonteRecurso;
use App\Models\EnderecoEntrega;
use App\Models\Processo;

class SolicitacaoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Solicitacao|Adicionar Solicitacao|Exibir Solicitacao|Editar Solicitacao|Deletar Solicitacao', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Solicitacao', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Solicitacao', ['only' => ['show']]);
        $this->middleware('permission:Editar Solicitacao', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Solicitacao', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('solicitacoes.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, Fornecedor $fornecedor, Orgao $orgao, TipoDocumento $tipo_documento, FonteRecurso $fonte_recurso)
    {
        if(!empty($request->modelo)){
            $modelo = Solicitacao::where('solicitacao_id', $request->modelo)->first();

            if(!$this->authorize('create', $modelo)) {
                return abort(403);
            }
        }else{
            $modelo = [];
        }

        return view('solicitacoes.create', [
            'fornecedores' => $fornecedor->where('fornecedor_status', 1)->orderBy('fornecedor_nome')->get(),
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get(),
            'tipos_documento' => $tipo_documento->where('tipo_documento_status', 1)->orderBy('tipo_documento_nome')->get(),
            'fontes_recurso' => $fonte_recurso->where('fonte_recurso_status', 1)->orderBy('fonte_recurso_nome')->get(),
            'modelo' => $modelo
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Solicitacao $solicitacao)
    {
        $rules = [];

        if($request->solicitacao_tipo == '3'){
            $rules += [
                'solicitacao_fornecedor_id' => 'required',
                'solicitacao_tipo_documento_id' => 'required',
                'solicitacao_numero_documento_pagamento' => 'required',
                'solicitacao_valor_pagamento' => 'required',
                'solicitacao_observacao_pagamento' => 'required',
            ];
        }else{
            $rules += [
                'solicitacao_fornecedor_id' => 'required_if:solicitacao_licitado,1',
                'solicitacao_objeto' => 'required',
                'solicitacao_justificativa' => 'required',
                'solicitacao_local_entrega' => 'required',
            ];
        }

        $rules += [
            'solicitacao_licitado' => 'required_unless:solicitacao_tipo,3',
            'solicitacao_licitacao_id' => 'required_if:solicitacao_licitado,1',
            'solicitacao_orgao_id' => 'required',
            'solicitacao_fonte_recurso_id' => 'required',
            'solicitacao_assunto' => 'required',
            'solicitacao_tipo' => 'required',
            'solicitacao_data' => 'required|date_format:d/m/Y'
        ];

        $validator = Validator::make($request->all(), $rules, $solicitacao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $solicitacao->solicitacao_orgao_id = $request->solicitacao_orgao_id;
        $solicitacao->solicitacao_numero_oficio = $request->solicitacao_numero_oficio;
        $solicitacao->solicitacao_tipo = $request->solicitacao_tipo;
        if($request->solicitacao_tipo == '1' or $request->solicitacao_tipo == '2'){
            $solicitacao->solicitacao_licitado = $request->solicitacao_licitado;
            if($request->solicitacao_licitado == 1){
                $solicitacao->solicitacao_licitacao_id = $request->solicitacao_licitacao_id;
                $solicitacao->solicitacao_fornecedor_id = $request->solicitacao_fornecedor_id;
            }else{
                $solicitacao->solicitacao_licitacao_id = null;
                $solicitacao->solicitacao_fornecedor_id = null;
            }
            $solicitacao->solicitacao_objeto = $request->solicitacao_objeto;
            $solicitacao->solicitacao_justificativa = $request->solicitacao_justificativa;
            $solicitacao->solicitacao_local_entrega = $request->solicitacao_local_entrega;
            $solicitacao->solicitacao_demais_informacoes = $request->solicitacao_demais_informacoes;
        }else{
            $solicitacao->solicitacao_fornecedor_id = $request->solicitacao_fornecedor_id;
            $solicitacao->solicitacao_licitado = 0;
            $solicitacao->solicitacao_licitacao_id = null;
            $solicitacao->solicitacao_objeto = null;
            $solicitacao->solicitacao_justificativa = null;
            $solicitacao->solicitacao_local_entrega = null;
            $solicitacao->solicitacao_demais_informacoes = null;
        }
        $solicitacao->solicitacao_assunto = $request->solicitacao_assunto;
        $solicitacao->solicitacao_fonte_recurso_id = $request->solicitacao_fonte_recurso_id;
        $solicitacao->solicitacao_numero = numeroSolicitacao($request->solicitacao_orgao_id, converteData($request->solicitacao_data));
        if($request->solicitacao_tipo == 3){
            $solicitacao->solicitacao_tipo_documento_id = $request->solicitacao_tipo_documento_id;
            $solicitacao->solicitacao_numero_documento_pagamento = $request->solicitacao_numero_documento_pagamento;
            $solicitacao->solicitacao_valor_pagamento = converteValor($request->solicitacao_valor_pagamento);
            $solicitacao->solicitacao_observacao_pagamento = $request->solicitacao_observacao_pagamento;
        }else{
            $solicitacao->solicitacao_tipo_documento_id = null;
            $solicitacao->solicitacao_numero_documento_pagamento = null;
            $solicitacao->solicitacao_valor_pagamento = null;
            $solicitacao->solicitacao_observacao_pagamento = null;
        }
        $solicitacao->solicitacao_data = converteData($request->solicitacao_data);
        $solicitacao->created_user_id = auth()->user()->id;
        $solicitacao->save();

        if($solicitacao){
            $solicitacao->atualiza_status();

            $usuarios = \App\Models\User::where('admin', 1)->get();

            Notification::send(
                $usuarios,
                new Notificacao([
                    'title' => 'Solicitação nº '.$solicitacao->solicitacao_numero.' foi gerada!',
                    'url' => route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id])
                ])
            );

            Log::gerar_log('atividades', 'Cadastro de solicitação '.$solicitacao->solicitacao_numero.', com ID #'.formatoId($solicitacao->solicitacao_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Solicitacao $solicitacao)
    {
        if(!$this->authorize('show', $solicitacao)) {
            return abort(403);
        }

        return view('solicitacoes.show', [
            'solicitacao' => $solicitacao
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Solicitacao $solicitacao, Fornecedor $fornecedor, Orgao $orgao, TipoDocumento $tipo_documento, FonteRecurso $fonte_recurso)
    {
        if(!$this->authorize('update', $solicitacao)) {
            return abort(403);
        }

        return view('solicitacoes.edit', [
            'solicitacao' => $solicitacao,
            'fornecedores' => $fornecedor->where('fornecedor_status', 1)->orderBy('fornecedor_nome')->get(),
            'orgaos' => $orgao->where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get(),
            'tipos_documento' => $tipo_documento->where('tipo_documento_status', 1)->orderBy('tipo_documento_nome')->get(),
            'fontes_recurso' => $fonte_recurso->where('fonte_recurso_status', 1)->orderBy('fonte_recurso_nome')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Solicitacao $solicitacao)
    {
        if(!$this->authorize('update', $solicitacao)) {
            return abort(403);
        }

        $rules = [];

        if($request->solicitacao_tipo == '3'){
            $rules += [
                'solicitacao_fornecedor_id' => 'required',
                'solicitacao_tipo_documento_id' => 'required',
                'solicitacao_numero_documento_pagamento' => 'required',
                'solicitacao_valor_pagamento' => 'required',
                'solicitacao_observacao_pagamento' => 'required',
            ];
        }else{
            $rules += [
                'solicitacao_fornecedor_id' => 'required_if:solicitacao_licitado,1',
                'solicitacao_objeto' => 'required',
                'solicitacao_justificativa' => 'required',
                'solicitacao_local_entrega' => 'required',
            ];
        }

        $rules += [
            'solicitacao_licitado' => 'required_unless:solicitacao_tipo,3',
            'solicitacao_licitacao_id' => 'required_if:solicitacao_licitado,1',
            'solicitacao_orgao_id' => 'required',
            'solicitacao_fonte_recurso_id' => 'required',
            'solicitacao_assunto' => 'required',
            'solicitacao_tipo' => 'required',
            'solicitacao_data' => 'required|date_format:d/m/Y'
        ];

        $validator = Validator::make($request->all(), $rules, $solicitacao->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }
        
        // dd($request->all());

        $solicitacao->solicitacao_orgao_id = $request->solicitacao_orgao_id;
        $solicitacao->solicitacao_numero_oficio = $request->solicitacao_numero_oficio;
        $solicitacao->solicitacao_tipo = $request->solicitacao_tipo;
        if($request->solicitacao_tipo == '1' or $request->solicitacao_tipo == '2'){
            $solicitacao->solicitacao_licitado = $request->solicitacao_licitado;
            if($request->solicitacao_licitado == 1){
                $solicitacao->solicitacao_fornecedor_id = $request->solicitacao_fornecedor_id;
                $solicitacao->solicitacao_licitacao_id = $request->solicitacao_licitacao_id;
            }else{
                $solicitacao->solicitacao_licitacao_id = null;
                $solicitacao->solicitacao_fornecedor_id = null;
            }
            $solicitacao->solicitacao_objeto = $request->solicitacao_objeto;
            $solicitacao->solicitacao_justificativa = $request->solicitacao_justificativa;
            $solicitacao->solicitacao_local_entrega = $request->solicitacao_local_entrega;
            $solicitacao->solicitacao_demais_informacoes = $request->solicitacao_demais_informacoes;
        }else{
            $solicitacao->solicitacao_fornecedor_id = $request->solicitacao_fornecedor_id;
            $solicitacao->solicitacao_licitado = 0;
            $solicitacao->solicitacao_licitacao_id = null;
            $solicitacao->solicitacao_objeto = null;
            $solicitacao->solicitacao_justificativa = null;
            $solicitacao->solicitacao_local_entrega = null;
            $solicitacao->solicitacao_demais_informacoes = null;
        }
        $solicitacao->solicitacao_assunto = $request->solicitacao_assunto;
        $solicitacao->solicitacao_fonte_recurso_id = $request->solicitacao_fonte_recurso_id;
        $solicitacao->solicitacao_numero = numeroSolicitacao($request->solicitacao_orgao_id, converteData($request->solicitacao_data));
        if($request->solicitacao_tipo == 3){
            $solicitacao->solicitacao_tipo_documento_id = $request->solicitacao_tipo_documento_id;
            $solicitacao->solicitacao_numero_documento_pagamento = $request->solicitacao_numero_documento_pagamento;
            $solicitacao->solicitacao_valor_pagamento = converteValor($request->solicitacao_valor_pagamento);
            $solicitacao->solicitacao_observacao_pagamento = $request->solicitacao_observacao_pagamento;
        }else{
            $solicitacao->solicitacao_tipo_documento_id = null;
            $solicitacao->solicitacao_numero_documento_pagamento = null;
            $solicitacao->solicitacao_valor_pagamento = null;
            $solicitacao->solicitacao_observacao_pagamento = null;
        }
        $solicitacao->solicitacao_data = converteData($request->solicitacao_data);
        $solicitacao->updated_user_id = auth()->user()->id;
        $solicitacao->save();

        if($solicitacao){
            $solicitacao->atualiza_status();
            
            Log::gerar_log('atividades', 'Alteração de solicitação '.$solicitacao->solicitacao_numero.', com ID #'.formatoId($solicitacao->solicitacao_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]);  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Solicitacao $solicitacao)
    {
        if(!$this->authorize('delete', $solicitacao)) {
            return abort(403);
        }

        if(Processo::where('processo_solicitacao_id', $solicitacao->solicitacao_id)->exists() or SolicitacaoItem::where('si_solicitacao_id', $solicitacao->solicitacao_id)->exists() or SolicitacaoItemTemp::where('si_solicitacao_id', $solicitacao->solicitacao_id)->exists()){
            alert()->warning('Este registro não pode ser deletado.');
            toastr()->warning('Este registro não pode ser deletado.', 'Alerta!');
            
            return redirect()->route('solicitacoes.index');
        }

        if($solicitacao->delete()){
            Log::gerar_log('atividades', 'Exclusão de solicitação '.$solicitacao->solicitacao_numero.', com ID #'.formatoId($solicitacao->solicitacao_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.index');
    }

    public function download_model_import()
    {   
        return response()->download(storage_path('app/public/table_models_exports/itens_solicitacao.xlsx'));
    }

    public function importForm(Solicitacao $solicitacao)
    {
        return view('solicitacoes.import', [
            'solicitacao' => $solicitacao
        ]);
    }

    public function importSave(Request $request, Solicitacao $solicitacao)
    {
        $this->validate($request, [
            'select_file'  => 'required|mimes:xls,xlsx'
        ], [
            'select_file.required' => 'Selecione um arquivo para importação.',
            'select_file.mimes' => 'O arquivo selecionado deve ser um arquivo do tipo: xls, xlsx.'
        ]);

        $import = Excel::import(new ItensSolicitacaoImport($solicitacao), $request->select_file);

        if($import){
            alert()->success('Dados importados com sucesso.');
            toastr()->success('Dados importados com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao importar dados.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]);
    }

    public function transferir(Solicitacao $solicitacao)
    {
        $temps = SolicitacaoItemTemp::get();

        foreach($temps as $temp){
            $item = new SolicitacaoItem();

            $item->si_solicitacao_id = $temp->si_solicitacao_id;
            $item->si_item = formatoId($temp->si_item, 3);
            $item->si_objeto = $temp->si_objeto;
            $item->si_unidade = $temp->si_unidade;
            $item->si_marca = $temp->si_marca;
            $item->si_modelo = $temp->si_modelo;
            $item->si_quantidade = $temp->si_quantidade;

            if($item->save()){
                $temp->delete();
            }
        }

        if($item){
            $item_temps = SolicitacaoItemTemp::get();

            if(count($item_temps) == 0){
                \DB::select('ALTER TABLE solicitacoes_itens_temp AUTO_INCREMENT = 1');
            }

            $solicitacao->atualiza_status();

            alert()->success('Dados tranferidos com sucesso.');
            toastr()->success('Dados tranferidos com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao transferir dados.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]);
    }

    public function limpar_importacao(Solicitacao $solicitacao)
    {
        $temps = SolicitacaoItemTemp::get();

        foreach($temps as $temp){
            $temp->delete();
        }

        if($temps){     
            \DB::select('ALTER TABLE solicitacoes_itens_temp AUTO_INCREMENT = 1');

            alert()->success('Limpeza de dados com sucesso.');
            toastr()->success('Limpeza de dados com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao limpar dados.', 'Opssss!');
        }

        return redirect()->route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]);
    }

    public function export($tipo, Solicitacao $solicitacao) 
    {
        if($tipo == 'excel'){
            return Excel::download(new ItensSolicitacaoExport, 'itens_solicitacao_'.$solicitacao->solicitacao_id.'.xlsx');
        }elseif($tipo == 'csv'){
            return Excel::download(new ItensSolicitacaoExport, 'itens_solicitacao_'.$solicitacao->solicitacao_id.'.csv');
        }elseif($tipo == 'html'){
            return Excel::download(new ItensSolicitacaoExport, 'itens_solicitacao_'.$solicitacao->solicitacao_id.'.html');
        }elseif($tipo == 'pdf'){
            return Excel::download(new ItensSolicitacaoExport, 'itens_solicitacao_'.$solicitacao->solicitacao_id.'.pdf');
        }else{
            return Excel::download(new ItensSolicitacaoExport, 'itens_solicitacao_'.$solicitacao->solicitacao_id.'.xlsx');
        }
    }

    public function impressao(Solicitacao $solicitacao)
    {
        $pdf = PDF::loadView('solicitacoes.impressos.solicitacao', [
            'solicitacao' => $solicitacao
        ]);

        $pdf->setPaper('a4', 'portrait'); //portrait / landscape
        return $pdf->stream('solicitacao.pdf');
    }
}
