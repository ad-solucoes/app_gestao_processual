<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Notificacao;
use App\Http\Controllers\LogController as Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;

use App\Models\Processo;
use App\Models\Solicitacao;
use App\Models\TipoDocumento;
use App\Models\UnidadeOrcamentaria;
use App\Models\ProjetoAtividade;
use App\Models\ElementoDespesa;
use App\Models\SubelementoDespesa;
use App\Models\Programa;

class ProcessoController extends Controller
{
    public function __construct(){
        $this->middleware('permission:Listar Processo|Adicionar Processo|Exibir Processo|Editar Processo|Deletar Processo', ['only' => ['index']]);
        $this->middleware('permission:Adicionar Processo', ['only' => ['create','store']]);
        $this->middleware('permission:Exibir Processo', ['only' => ['show']]);
        $this->middleware('permission:Editar Processo', ['only' => ['edit','update']]);
        $this->middleware('permission:Deletar Processo', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('processos.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(TipoDocumento $tipo_documento, UnidadeOrcamentaria $unidade_orcamentaria, ProjetoAtividade $projeto_atividade, ElementoDespesa $elemento_despesa, SubelementoDespesa $subelemento_despesa, Programa $programa)
    {
        return view('processos.create', [
            'tipos_documento' => $tipo_documento->where('tipo_documento_status', 1)->orderBy('tipo_documento_nome')->get(),
            'unidades_orcamentaria' => $unidade_orcamentaria->where('unidade_orcamentaria_status', 1)->orderBy('unidade_orcamentaria_codigo')->get(),
            'projetos_atividade' => $projeto_atividade->where('projeto_atividade_status', 1)->orderBy('projeto_atividade_codigo')->get(),
            'elementos_despesa' => $elemento_despesa->where('elemento_despesa_status', 1)->orderBy('elemento_despesa_codigo')->get(),
            'subelementos_despesa' => $subelemento_despesa->where('subelemento_despesa_status', 1)->orderBy('subelemento_despesa_codigo')->get(),
            'programas' => $programa->where('programa_status', 1)->orderBy('programa_codigo')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Processo $processo)
    {
        $rules = [];

        if($request->tela == 'tela1'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias1;
            $request['processo_solicitacao_orcamentaria'] = $request->processo_solicitacao_orcamentaria1;
            $request['processo_solicitacao_execucao'] = $request->processo_solicitacao_execucao1;
            $request['processo_despacho_execucao'] = $request->processo_despacho_execucao1;
            $request['processo_encaminhamento_unidade'] = $request->processo_encaminhamento_unidade1;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_pagamento'] = $request->processo_solicitacao_pagamento1;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade1;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias1;
            $request['processo_data_solicitacao_orcamentaria'] = $request->processo_data_solicitacao_orcamentaria1;
            $request['processo_unidade_orc_id'] = $request->processo_unidade_orc_id1;
            $request['processo_projeto_at_id'] = $request->processo_projeto_at_id1;
            $request['processo_elemento_desp_id'] = $request->processo_elemento_desp_id1;
            $request['processo_subelemento_desp_id'] = $request->processo_subelemento_desp_id1;
            $request['processo_programa_id'] = $request->processo_programa_id1;
            $request['processo_data_solicitacao_execucao'] = $request->processo_data_solicitacao_execucao1;
            $request['processo_data_despacho_execucao'] = $request->processo_data_despacho_execucao1;
            $request['processo_data_encaminhamento_unidade'] = $request->processo_data_encaminhamento_unidade1;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade1;
            $request['processo_tipo_documento_id'] = $request->processo_tipo_documento_id1;
            $request['processo_numero_documento_pagamento'] = $request->processo_numero_documento_pagamento1;
            $request['processo_data_solicitacao_pagamento'] = $request->processo_data_solicitacao_pagamento1;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias1' => 'required_if:processo_despacho_providencias,1',
                'processo_data_solicitacao_orcamentaria1' => 'required_if:processo_solicitacao_orcamentaria,1',
                'processo_unidade_orc_id1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_projeto_at_id1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_elemento_desp_id1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_subelemento_desp_id1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_programa_id1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_solicitacao_execucao1' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_despacho_execucao1' => 'required_if:processo_despacho_execucao,1',
                'processo_data_encaminhamento_unidade1' => 'required_if:processo_encaminhamento_unidade,1',
                'processo_data_encaminhamento_contabilidade1' => 'required_if:processo_encaminhamento_contabilidade1,1',
                'processo_tipo_documento_id1' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_numero_documento_pagamento1' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_data_solicitacao_pagamento1' => 'required_if:processo_solicitacao_pagamento,1',
            ];

        }elseif($request->tela == 'tela2'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias2;
            $request['processo_solicitacao_orcamentaria'] = 0;
            $request['processo_solicitacao_execucao'] = $request->processo_solicitacao_execucao2;
            $request['processo_despacho_execucao'] = $request->processo_despacho_execucao2;
            $request['processo_encaminhamento_unidade'] = $request->processo_encaminhamento_unidade2;
            $request['processo_autorizacao_fornecimento_servico'] = $request->processo_autorizacao_fornecimento_servico2;
            $request['processo_solicitacao_pagamento'] = $request->processo_solicitacao_pagamento2;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade2;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias2;
            $request['processo_data_solicitacao_execucao'] = $request->processo_data_solicitacao_execucao2;
            $request['processo_data_despacho_execucao'] = $request->processo_data_despacho_execucao2;
            $request['processo_data_encaminhamento_unidade'] = $request->processo_data_encaminhamento_unidade2;
            $request['processo_data_autorizacao_fornecimento_servico'] = $request->processo_data_autorizacao_fornecimento_servico2;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade2;
            $request['processo_tipo_documento_id'] = $request->processo_tipo_documento_id2;
            $request['processo_numero_documento_pagamento'] = $request->processo_numero_documento_pagamento2;
            $request['processo_data_solicitacao_pagamento'] = $request->processo_data_solicitacao_pagamento2;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias2' => 'required_if:processo_despacho_providencias,1',
                'processo_data_solicitacao_execucao2' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_despacho_execucao2' => 'required_if:processo_despacho_execucao,1',
                'processo_data_autorizacao_fornecimento_servico2' => 'required_if:processo_autorizacao_fornecimento_servico,1',
                'processo_data_encaminhamento_unidade2' => 'required_if:processo_encaminhamento_unidade,1',
                'processo_data_encaminhamento_contabilidade2' => 'required_if:processo_encaminhamento_contabilidade,1',
                'processo_tipo_documento_id2' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_numero_documento_pagamento2' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_data_solicitacao_pagamento2' => 'required_if:processo_solicitacao_pagamento,1'
            ];
        }elseif($request->tela == 'tela3'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias3;
            $request['processo_solicitacao_orcamentaria'] = 0;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_execucao'] = 0;
            $request['processo_despacho_execucao'] = 0;
            $request['processo_encaminhamento_unidade'] = 0;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_pagamento'] = 0;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade3;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias3;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade3;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias3' => 'required_if:processo_despacho_providencias,1',
                'processo_data_encaminhamento_contabilidade3' => 'required_if:processo_encaminhamento_contabilidade,1'
            ];
        }           

        $validator = Validator::make($request->all(), $rules, $processo->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $solicitacao = \App\Models\Solicitacao::find($request->processo_solicitacao_id);

        $processo->processo_solicitacao_id = $request->processo_solicitacao_id;
        $processo->processo_numero = numeroProcesso($solicitacao->solicitacao_orgao_id, converteData($request->processo_data));
        $processo->processo_data = converteData($request->processo_data);
        $processo->processo_despacho_providencias = $request->processo_despacho_providencias;
        if($request->processo_despacho_providencias == 1){
            $processo->processo_data_despacho_providencias = converteData($request->processo_data_despacho_providencias);
        }else{
            $processo->processo_data_despacho_providencias = null;
        }
        $processo->processo_solicitacao_orcamentaria = $request->processo_solicitacao_orcamentaria;
        if($request->processo_solicitacao_orcamentaria == 1){
            $processo->processo_data_solicitacao_orcamentaria = converteData($request->processo_data_solicitacao_orcamentaria);
        }else{
            $processo->processo_data_solicitacao_orcamentaria = null;
        }
        $processo->processo_solicitacao_execucao = $request->processo_solicitacao_execucao;
        if($request->processo_solicitacao_execucao == 1){
            $processo->processo_unidade_orc_id = $request->processo_unidade_orc_id;
            $processo->processo_projeto_at_id = $request->processo_projeto_at_id;
            $processo->processo_elemento_desp_id = $request->processo_elemento_desp_id;
            $processo->processo_subelemento_desp_id = $request->processo_subelemento_desp_id;
            $processo->processo_programa_id = $request->processo_programa_id;
            $processo->processo_data_solicitacao_execucao = converteData($request->processo_data_solicitacao_execucao);
        }else{
            $processo->processo_unidade_orc_id = null;
            $processo->processo_projeto_at_id = null;
            $processo->processo_elemento_desp_id = null;
            $processo->processo_subelemento_desp_id = null;
            $processo->processo_programa_id = null;
            $processo->processo_data_solicitacao_execucao = null;
        }
        $processo->processo_despacho_execucao = $request->processo_despacho_execucao;
        if($request->processo_despacho_execucao == 1){
            $processo->processo_data_despacho_execucao = converteData($request->processo_data_despacho_execucao);
        }else{
            $processo->processo_data_despacho_execucao = null;
        }
        $processo->processo_autorizacao_fornecimento_servico = $request->processo_autorizacao_fornecimento_servico;
        if($request->processo_autorizacao_fornecimento_servico == 1){
            $processo->processo_data_autorizacao_fornecimento_servico = converteData($request->processo_data_autorizacao_fornecimento_servico);
        }else{
            $processo->processo_data_autorizacao_fornecimento_servico = null;
        }
        $processo->processo_encaminhamento_unidade = $request->processo_encaminhamento_unidade;
        if($request->processo_encaminhamento_unidade == 1){
            $processo->processo_data_encaminhamento_unidade = converteData($request->processo_data_encaminhamento_unidade);
        }else{
            $processo->processo_data_encaminhamento_unidade = null;
        }
        $processo->processo_solicitacao_pagamento = $request->processo_solicitacao_pagamento;
        if($request->processo_solicitacao_pagamento == 1){
            $processo->processo_tipo_documento_id = $request->processo_tipo_documento_id;
            $processo->processo_numero_documento_pagamento = $request->processo_numero_documento_pagamento;
            $processo->processo_observacao_pagamento = $request->processo_observacao_pagamento ?? null;
            $processo->processo_data_solicitacao_pagamento = converteData($request->processo_data_solicitacao_pagamento);
        }else{
            $processo->processo_tipo_documento_id = null;
            $processo->processo_numero_documento_pagamento = null;
            $processo->processo_observacao_pagamento = null;
            $processo->processo_data_solicitacao_pagamento = null;
        }
        $processo->processo_encaminhamento_contabilidade = $request->processo_encaminhamento_contabilidade;
        if($request->processo_encaminhamento_contabilidade == 1){
            $processo->processo_data_encaminhamento_contabilidade = converteData($request->processo_data_encaminhamento_contabilidade);
        }else{
            $processo->processo_data_encaminhamento_contabilidade = null;
        }
        $processo->created_user_id = auth()->user()->id;
        $processo->save();

        if($processo){
            $usuarios = \App\Models\User::where('orgao_id', $solicitacao->solicitacao_orgao_id)->get();

            Notification::send(
                $usuarios, 
                new Notificacao([
                    'title' => 'Solicitação nº '.$processo->solicitacao->solicitacao_numero.' foi processada!',
                    'url' => route('processos.show', ['processo' => $processo->processo_id])
                ])
            );

            $solicitacao->atualiza_status();

            Log::gerar_log('atividades', 'Cadastro de processo '.$processo->processo_data.', com ID #'.formatoId($processo->processo_id, 6).' com sucesso');
            alert()->success('Registro adicionado com sucesso.');
            toastr()->success('Registro adicionado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao adicionar registro.', 'Opssss!');
        }

        return redirect()->route('processos.show', ['processo' => $processo->processo_id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Processo $processo)
    {
        return view('processos.show', [
            'processo' => $processo
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Processo $processo, TipoDocumento $tipo_documento, UnidadeOrcamentaria $unidade_orcamentaria, ProjetoAtividade $projeto_atividade, ElementoDespesa $elemento_despesa, SubelementoDespesa $subelemento_despesa, Programa $programa)
    {
        if($processo->solicitacao){
            if($processo->solicitacao->solicitacao_tipo == '1' or $processo->solicitacao->solicitacao_tipo == '2'){
                if($processo->solicitacao->solicitacao_licitado != 1){
                    $tela = 'tela1';
                }else{
                    $tela = 'tela2';
                }
            }else{
                $tela = 'tela3';
            }
        }

        if($tela == 'tela1'){
            $processo['processo_despacho_providencias1'] = $processo->processo_despacho_providencias;
            $processo['processo_solicitacao_orcamentaria1'] = $processo->processo_solicitacao_orcamentaria;
            $processo['processo_solicitacao_execucao1'] = $processo->processo_solicitacao_execucao;
            $processo['processo_despacho_execucao1'] = $processo->processo_despacho_execucao;
            $processo['processo_encaminhamento_unidade1'] = $processo->processo_encaminhamento_unidade;
            $processo['processo_solicitacao_pagamento1'] = $processo->processo_solicitacao_pagamento;
            $processo['processo_encaminhamento_contabilidade1'] = $processo->processo_encaminhamento_contabilidade;

            $processo['processo_data_despacho_providencias1'] = $processo->processo_data_despacho_providencias;
            $processo['processo_data_solicitacao_orcamentaria1'] = $processo->processo_data_solicitacao_orcamentaria;
            $processo['processo_unidade_orc_id1'] = $processo->processo_unidade_orc_id;
            $processo['processo_projeto_at_id1'] = $processo->processo_projeto_at_id;
            $processo['processo_elemento_desp_id1'] = $processo->processo_elemento_desp_id;
            $processo['processo_subelemento_desp_id1'] = $processo->processo_subelemento_desp_id;
            $processo['processo_programa_id1'] = $processo->processo_programa_id;
            $processo['processo_data_solicitacao_execucao1'] = $processo->processo_data_solicitacao_execucao;
            $processo['processo_data_despacho_execucao1'] = $processo->processo_data_despacho_execucao;
            $processo['processo_data_encaminhamento_unidade1'] = $processo->processo_data_encaminhamento_unidade;
            $processo['processo_data_encaminhamento_contabilidade1'] = $processo->processo_data_encaminhamento_contabilidade;
            $processo['processo_tipo_documento_id1'] = $processo->processo_tipo_documento_id;
            $processo['processo_numero_documento_pagamento1'] = $processo->processo_numero_documento_pagamento;
            $processo['processo_data_solicitacao_pagamento1'] = $processo->processo_data_solicitacao_pagamento;
        }elseif($tela == 'tela2'){
            $processo['processo_despacho_providencias2'] = $processo->processo_despacho_providencias;
            $processo['processo_solicitacao_execucao2'] = $processo->processo_solicitacao_execucao;
            $processo['processo_despacho_execucao2'] = $processo->processo_despacho_execucao;
            $processo['processo_encaminhamento_unidade2'] = $processo->processo_encaminhamento_unidade;
            $processo['processo_autorizacao_fornecimento_servico2'] = $processo->processo_autorizacao_fornecimento_servico;
            $processo['processo_solicitacao_pagamento2'] = $processo->processo_solicitacao_pagamento;
            $processo['processo_encaminhamento_contabilidade2'] = $processo->processo_encaminhamento_contabilidade;

            $processo['processo_data_despacho_providencias2'] = $processo->processo_data_despacho_providencias;
            $processo['processo_data_solicitacao_execucao2'] = $processo->processo_data_solicitacao_execucao;
            $processo['processo_data_despacho_execucao2'] = $processo->processo_data_despacho_execucao;
            $processo['processo_data_encaminhamento_unidade2'] = $processo->processo_data_encaminhamento_unidade;
            $processo['processo_data_autorizacao_fornecimento_servico2'] = $processo->processo_data_autorizacao_fornecimento_servico;
            $processo['processo_data_encaminhamento_contabilidade2'] = $processo->processo_data_encaminhamento_contabilidade;
            $processo['processo_tipo_documento_id2'] = $processo->processo_tipo_documento_id;
            $processo['processo_numero_documento_pagamento2'] = $processo->processo_numero_documento_pagamento;
            $processo['processo_data_solicitacao_pagamento2'] = $processo->processo_data_solicitacao_pagamento;
        }elseif($tela == 'tela3'){
            $processo['processo_despacho_providencias3'] = $processo->processo_despacho_providencias;
            $processo['processo_data_despacho_providencias3'] = $processo->processo_data_despacho_providencias;
            $processo['processo_encaminhamento_contabilidade3'] = $processo->processo_encaminhamento_contabilidade;
            $processo['processo_data_encaminhamento_contabilidade3'] = $processo->processo_data_encaminhamento_contabilidade;
        }

        return view('processos.edit', [
            'processo' => $processo,
            'tipos_documento' => $tipo_documento->where('tipo_documento_status', 1)->orderBy('tipo_documento_nome')->get(),
            'unidades_orcamentaria' => $unidade_orcamentaria->where('unidade_orcamentaria_status', 1)->orderBy('unidade_orcamentaria_codigo')->get(),
            'projetos_atividade' => $projeto_atividade->where('projeto_atividade_status', 1)->orderBy('projeto_atividade_codigo')->get(),
            'elementos_despesa' => $elemento_despesa->where('elemento_despesa_status', 1)->orderBy('elemento_despesa_codigo')->get(),
            'subelementos_despesa' => $subelemento_despesa->where('subelemento_despesa_status', 1)->orderBy('subelemento_despesa_codigo')->get(),
            'programas' => $programa->where('programa_status', 1)->orderBy('programa_codigo')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Processo $processo)
    {
        $rules = [];

        if($request->tela == 'tela1'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias1;
            $request['processo_solicitacao_orcamentaria'] = $request->processo_solicitacao_orcamentaria1;
            $request['processo_solicitacao_execucao'] = $request->processo_solicitacao_execucao1;
            $request['processo_despacho_execucao'] = $request->processo_despacho_execucao1;
            $request['processo_encaminhamento_unidade'] = $request->processo_encaminhamento_unidade1;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_pagamento'] = $request->processo_solicitacao_pagamento1;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade1;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias1;
            $request['processo_data_solicitacao_orcamentaria'] = $request->processo_data_solicitacao_orcamentaria1;
            $request['processo_unidade_orc_id'] = $request->processo_unidade_orc_id1;
            $request['processo_projeto_at_id'] = $request->processo_projeto_at_id1;
            $request['processo_elemento_desp_id'] = $request->processo_elemento_desp_id1;
            $request['processo_subelemento_desp_id'] = $request->processo_subelemento_desp_id1;
            $request['processo_programa_id'] = $request->processo_programa_id1;
            $request['processo_data_solicitacao_execucao'] = $request->processo_data_solicitacao_execucao1;
            $request['processo_data_despacho_execucao'] = $request->processo_data_despacho_execucao1;
            $request['processo_data_encaminhamento_unidade'] = $request->processo_data_encaminhamento_unidade1;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade1;
            $request['processo_tipo_documento_id'] = $request->processo_tipo_documento_id1;
            $request['processo_numero_documento_pagamento'] = $request->processo_numero_documento_pagamento1;
            $request['processo_data_solicitacao_pagamento'] = $request->processo_data_solicitacao_pagamento1;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias' => 'required_if:processo_despacho_providencias,1',
                'processo_data_solicitacao_orcamentaria' => 'required_if:processo_solicitacao_orcamentaria,1',
                'processo_unidade_orc_id' => 'required_if:processo_solicitacao_execucao,1',
                'processo_projeto_at_id' => 'required_if:processo_solicitacao_execucao,1',
                'processo_elemento_desp_id' => 'required_if:processo_solicitacao_execucao,1',
                'processo_subelemento_desp_id' => 'required_if:processo_solicitacao_execucao,1',
                'processo_programa_id' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_solicitacao_execucao' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_despacho_execucao' => 'required_if:processo_despacho_execucao,1',
                'processo_data_encaminhamento_unidade' => 'required_if:processo_encaminhamento_unidade,1',
                'processo_data_encaminhamento_contabilidade' => 'required_if:processo_encaminhamento_contabilidade1,1',
                'processo_tipo_documento_id' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_numero_documento_pagamento' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_data_solicitacao_pagamento' => 'required_if:processo_solicitacao_pagamento,1',
            ];

        }elseif($request->tela == 'tela2'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias2;
            $request['processo_solicitacao_orcamentaria'] = 0;
            $request['processo_solicitacao_execucao'] = $request->processo_solicitacao_execucao2;
            $request['processo_despacho_execucao'] = $request->processo_despacho_execucao2;
            $request['processo_encaminhamento_unidade'] = $request->processo_encaminhamento_unidade2;
            $request['processo_autorizacao_fornecimento_servico'] = $request->processo_autorizacao_fornecimento_servico2;
            $request['processo_solicitacao_pagamento'] = $request->processo_solicitacao_pagamento2;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade2;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias2;
            $request['processo_data_solicitacao_execucao'] = $request->processo_data_solicitacao_execucao2;
            $request['processo_data_despacho_execucao'] = $request->processo_data_despacho_execucao2;
            $request['processo_data_encaminhamento_unidade'] = $request->processo_data_encaminhamento_unidade2;
            $request['processo_data_autorizacao_fornecimento_servico'] = $request->processo_data_autorizacao_fornecimento_servico2;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade2;
            $request['processo_tipo_documento_id'] = $request->processo_tipo_documento_id2;
            $request['processo_numero_documento_pagamento'] = $request->processo_numero_documento_pagamento2;
            $request['processo_data_solicitacao_pagamento'] = $request->processo_data_solicitacao_pagamento2;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias' => 'required_if:processo_despacho_providencias,1',
                'processo_data_solicitacao_execucao' => 'required_if:processo_solicitacao_execucao,1',
                'processo_data_despacho_execucao' => 'required_if:processo_despacho_execucao,1',
                'processo_data_autorizacao_fornecimento_servico' => 'required_if:processo_autorizacao_fornecimento_servico,1',
                'processo_data_encaminhamento_unidade' => 'required_if:processo_encaminhamento_unidade,1',
                'processo_data_encaminhamento_contabilidade' => 'required_if:processo_encaminhamento_contabilidade,1',
                'processo_tipo_documento_id' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_numero_documento_pagamento' => 'required_if:processo_solicitacao_pagamento,1',
                'processo_data_solicitacao_pagamento' => 'required_if:processo_solicitacao_pagamento,1'
            ];
        }elseif($request->tela == 'tela3'){
            $request['processo_despacho_providencias'] = $request->processo_despacho_providencias3;
            $request['processo_solicitacao_orcamentaria'] = 0;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_execucao'] = 0;
            $request['processo_despacho_execucao'] = 0;
            $request['processo_encaminhamento_unidade'] = 0;
            $request['processo_autorizacao_fornecimento_servico'] = 0;
            $request['processo_solicitacao_pagamento'] = 0;
            $request['processo_encaminhamento_contabilidade'] = $request->processo_encaminhamento_contabilidade3;

            $request['processo_data_despacho_providencias'] = $request->processo_data_despacho_providencias3;
            $request['processo_data_encaminhamento_contabilidade'] = $request->processo_data_encaminhamento_contabilidade3;

            $rules += [
                'processo_solicitacao_id' => 'required',
                'processo_data' => 'required|date_format:d/m/Y',
                'processo_data_despacho_providencias' => 'required_if:processo_despacho_providencias,1',
                'processo_data_encaminhamento_contabilidade' => 'required_if:processo_encaminhamento_contabilidade,1'
            ];
        }            

        $validator = Validator::make($request->all(), $rules, $processo->messages);

        if($validator->fails()){
            $errors = $validator->errors();
            return redirect()->back()
                ->with('toast_error', $validator->messages()->all()[0])
                ->withErrors($validator)
                ->withInput();
        }

        $solicitacao = \App\Models\Solicitacao::find($request->processo_solicitacao_id);

        $processo->processo_solicitacao_id = $request->processo_solicitacao_id;
        $processo->processo_numero = numeroProcesso($solicitacao->solicitacao_orgao_id, converteData($request->processo_data));
        $processo->processo_data = converteData($request->processo_data);
        $processo->processo_despacho_providencias = $request->processo_despacho_providencias;
        if($request->processo_despacho_providencias == 1){
            $processo->processo_data_despacho_providencias = converteData($request->processo_data_despacho_providencias);
        }else{
            $processo->processo_data_despacho_providencias = null;
        }
        $processo->processo_solicitacao_orcamentaria = $request->processo_solicitacao_orcamentaria;
        if($request->processo_solicitacao_orcamentaria == 1){
            $processo->processo_data_solicitacao_orcamentaria = converteData($request->processo_data_solicitacao_orcamentaria);
        }else{
            $processo->processo_data_solicitacao_orcamentaria = null;
        }
        $processo->processo_solicitacao_execucao = $request->processo_solicitacao_execucao;
        if($request->processo_solicitacao_execucao == 1){
            $processo->processo_unidade_orc_id = $request->processo_unidade_orc_id;
            $processo->processo_projeto_at_id = $request->processo_projeto_at_id;
            $processo->processo_elemento_desp_id = $request->processo_elemento_desp_id;
            $processo->processo_subelemento_desp_id = $request->processo_subelemento_desp_id;
            $processo->processo_programa_id = $request->processo_programa_id;
            $processo->processo_data_solicitacao_execucao = converteData($request->processo_data_solicitacao_execucao);
        }else{
            $processo->processo_unidade_orc_id = null;
            $processo->processo_projeto_at_id = null;
            $processo->processo_elemento_desp_id = null;
            $processo->processo_subelemento_desp_id = null;
            $processo->processo_programa_id = null;
            $processo->processo_data_solicitacao_execucao = null;
        }
        $processo->processo_despacho_execucao = $request->processo_despacho_execucao;
        if($request->processo_despacho_execucao == 1){
            $processo->processo_data_despacho_execucao = converteData($request->processo_data_despacho_execucao);
        }else{
            $processo->processo_data_despacho_execucao = null;
        }
        $processo->processo_autorizacao_fornecimento_servico = $request->processo_autorizacao_fornecimento_servico;
        if($request->processo_autorizacao_fornecimento_servico == 1){
            $processo->processo_data_autorizacao_fornecimento_servico = converteData($request->processo_data_autorizacao_fornecimento_servico);
        }else{
            $processo->processo_data_autorizacao_fornecimento_servico = null;
        }
        $processo->processo_encaminhamento_unidade = $request->processo_encaminhamento_unidade;
        if($request->processo_encaminhamento_unidade == 1){
            $processo->processo_data_encaminhamento_unidade = converteData($request->processo_data_encaminhamento_unidade);
        }else{
            $processo->processo_data_encaminhamento_unidade = null;
        }
        $processo->processo_solicitacao_pagamento = $request->processo_solicitacao_pagamento;
        if($request->processo_solicitacao_pagamento == 1){
            $processo->processo_tipo_documento_id = $request->processo_tipo_documento_id;
            $processo->processo_numero_documento_pagamento = $request->processo_numero_documento_pagamento;
            $processo->processo_observacao_pagamento = $request->processo_observacao_pagamento ?? null;
            $processo->processo_data_solicitacao_pagamento = converteData($request->processo_data_solicitacao_pagamento);
        }else{
            $processo->processo_tipo_documento_id = null;
            $processo->processo_numero_documento_pagamento = null;
            $processo->processo_observacao_pagamento = null;
            $processo->processo_data_solicitacao_pagamento = null;
        }
        $processo->processo_encaminhamento_contabilidade = $request->processo_encaminhamento_contabilidade;
        if($request->processo_encaminhamento_contabilidade == 1){
            $processo->processo_data_encaminhamento_contabilidade = converteData($request->processo_data_encaminhamento_contabilidade);
        }else{
            $processo->processo_data_encaminhamento_contabilidade = null;
        }
        $processo->processo_status = $request->processo_status;
        $processo->updated_user_id = auth()->user()->id;
        $processo->save();

        if($processo){
            $solicitacao->atualiza_status();

            Log::gerar_log('atividades', 'Alteração de processo '.$processo->processo_data.', com ID #'.formatoId($processo->processo_id, 6).' com sucesso');
            alert()->success('Registro editado com sucesso.');
            toastr()->success('Registro editado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao editar registro.', 'Opssss!');
        }

        return redirect()->route('processos.show', ['processo' => $processo->processo_id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Processo $processo)
    {
        if($processo->delete()){
            $solicitacao = \App\Models\Solicitacao::find($processo->processo_solicitacao_id);
            $solicitacao->atualiza_status();

            Log::gerar_log('atividades', 'Exclusão de processo '.$processo->processo_data.', com ID #'.formatoId($processo->processo_id, 6).' com sucesso');
            alert()->success('Registro deletado com sucesso.');
            toastr()->success('Registro deletado com sucesso.', 'Sucesso!');
        }else{
            toastr()->error('Erro ao deletar registro.', 'Opssss!');
        }

        return redirect()->route('processos.index');
    }

    public function impressao(Request $request, Processo $processo, $tipo)
    {
        if($tipo == 'capa_processo'){
            $pdf = PDF::loadView('processos.impressos.capa_processo', [
                'qrcode' => base64_encode(QrCode::format('svg')->size(200)->errorCorrection('H')->generate(route('buscar_processo', ['processo' => $processo->processo_numero]))),
                'processo' => $processo
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('capa_processo.pdf');
        }elseif($tipo == 'documentos_rito_processo'){
            $pdf = PDF::loadView('processos.impressos.documentos_rito_processo', [
                'processo' => $processo
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('documentos_rito_processo.pdf');
        }elseif($tipo == 'todos_documentos'){
            $pdf = PDF::loadView('processos.impressos.todos_documentos', [
                'data' => [
                    'request' => $request,
                    'processo' => $processo
                ]
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('todos_documentos.pdf');
        }elseif($tipo == 'solicitacao_inicial'){
            $pdf = PDF::loadView('processos.impressos.solicitacao_inicial', [
                'data' => [
                    'request' => $request,
                    'processo' => $processo
                ]
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('solicitacao_inicial.pdf');
        }elseif($tipo == 'ordem_fornecimento_servico'){
            $pdf = PDF::loadView('processos.impressos.ordem_fornecimento', [
                'data' => [
                    'request' => $request,
                    'processo' => $processo
                ]
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('ordem_fornecimento.pdf');
        }elseif($tipo == 'solicitacao_pagamento'){
            $pdf = PDF::loadView('processos.impressos.solicitacao_pagamento', [
                'data' => [
                    'request' => $request,
                    'processo' => $processo
                ]
            ]);

            $pdf->setPaper('a4', 'portrait'); //portrait / landscape
            return $pdf->stream('solicitacao_pagamento.pdf');
        }
    }
}
