@extends('layouts.app')

@section('title', 'Processos - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('processos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Processos - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Processo</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($processo->processo_id, 2) }}</b></li>
	<li><small>Número do Processo: </small><b>{{ $processo->processo_numero }}</b></li>
	<li><small>Data do Processo: </small><b>{{ formatoData($processo->processo_data) }}</b></li>
	<li>
		<small><b>INFORMAÇÕES DA SOLICITAÇÃO:</b></small>
		<ul>
			<li>
				<small>Status:</small>
				@if($processo->solicitacao->solicitacao_status == '1')
		            <span class="badge badge-danger">{{ $processo->solicitacao->status() }}</span>
		        @elseif($processo->solicitacao->solicitacao_status == '2')
		            <span class="badge badge-warning">{{ $processo->solicitacao->status() }}</span>
		        @elseif($processo->solicitacao->solicitacao_status == '3')
		            <span class="badge badge-primary">{{ $processo->solicitacao->status() }}</span>
		        @elseif($processo->solicitacao->solicitacao_status == '4')
		            <span class="badge badge-secondary">{{ $processo->solicitacao->status() }}</span>
		        @elseif($processo->solicitacao->solicitacao_status == '5')
		            <span class="badge badge-success">{{ $processo->solicitacao->status() }}</span>
		        @endif
			</li>
			<li><small>Número da Solicitação: </small><b>{{ $processo->solicitacao->solicitacao_numero }}</b></li>
			<li><small>Data da Solicitação: </small><b>{{ formatoData($processo->solicitacao->solicitacao_data) }}</b></li>
			<li><small>Unidade Requisitante: </small><b>{{ $processo->solicitacao->orgao->orgao_nome }}</b></li>
			@if($processo->solicitacao->solicitacao_fornecedor_id != null)
			<li><small>Fornecedor: </small><b>{{ $processo->solicitacao->fornecedor->fornecedor_nome }}</b></li>
			@endif
			<li>
				<small>Tipo de Solicitação:</small>
		        @if($processo->solicitacao->solicitacao_tipo == '1')
		            Aquisição
		        @elseif($processo->solicitacao->solicitacao_tipo == '2')
		            Contratação
		        @elseif($processo->solicitacao->solicitacao_tipo == '3')
		            Convênio
		        @endif
		    </li>
		    @if($processo->solicitacao->solicitacao_tipo == '3')
		    <li><small>Tipo de Documento: </small><b>{{ $processo->solicitacao->tipo_documento->tipo_documento_nome }}</b></li>
		    <li><small>Número de Documento: </small><b>{{ $processo->solicitacao->solicitacao_numero_documento_pagamento }}</b></li>
		    <li><small>Valor: </small><b>{{ formatoValor($processo->solicitacao->solicitacao_valor_pagamento) }}</b></li>
		    <li><small>Observação: </small><b>{{ $processo->solicitacao->solicitacao_observacao_pagamento }}</b></li>
		    @else
		    <li>
		    	<small>Licitado:</small>
		        @if($processo->solicitacao->solicitacao_licitado == 1)
		            <span class="badge badge-success">SIM</span>
		        @else
		            <span class="badge badge-danger">NÃO</span>
		        @endif
		    </li>
		    @if($processo->solicitacao->solicitacao_licitado)
			<li><small>Modalidade: </small><b>{{ $processo->solicitacao->licitacao->modalidade->modalidade_nome }}</b></li>
			<li><small>Licitação: </small><b>{{ $processo->solicitacao->licitacao->licitacao_numero }}</b></li>
			@endif
			<li><small>Objeto: </small><b>{{ $processo->solicitacao->solicitacao_objeto }}</b></li>
			<li><small>Justifica: </small><b>{{ $processo->solicitacao->solicitacao_justificativa }}</b></li>
			<li><small>Local da Entrega: </small><b>{{ $processo->solicitacao->solicitacao_local_entrega }}</b></li>
			<li><small>Demais Informações: </small><b>{{ $processo->solicitacao->solicitacao_demais_informacoes }}</b></li>
		    @endif    
		</ul>	
	</li>
	<li>
		<small>Status:</small>
		@if($processo->processo_status == '1')
            <span class="badge badge-warning">{{ $processo->status() }}</span>
        @elseif($processo->processo_status == '2')
            <span class="badge badge-success">{{ $processo->status() }}</span>
        @elseif($processo->processo_status == '3')
            <span class="badge badge-danger">{{ $processo->status() }}</span>
        @endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Editar Processo')
				<a href="{{ route('processos.edit', ['processo' => $processo->processo_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Processo</a>
				@else
				<a href="#" class="btn btn-warning btn-principal disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Processo</a>
				@endcan
			</li>
		</ul>
	</li>
</ul>

<div class="linha-divisor"></div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-print fa-fw"></i> Área de Impressão</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Impressões disponíveis para este processo</p>

<div class="row mt-4">
	<div class="col-md-7 ml-4">
		<ul class="list-group">
			<li class="list-group-item">
				<a href="{{ route('processos.impressao', ['processo' => $processo->processo_id, 'tipo' => 'capa_processo']) }}" target="_blank"><h5 class="m-b-5"><i class="fa fa-print fa-fw"></i> Capa do Processo</h5></a>
				<span id="passwordHelpBlock" class="form-text text-muted">Impressão da capa do processo.</span>
			</li>
			<li class="list-group-item">
				<a href="{{ route('processos.impressao', ['processo' => $processo->processo_id, 'tipo' => 'documentos_rito_processo']) }}" target="_blank"><h5 class="m-b-5"><i class="fa fa-print fa-fw"></i> Todos os Documentos do Rito</h5></a>
				<span id="passwordHelpBlock" class="form-text text-muted">Impressão dos documentos vínculados ao processo.</span>
			</li>
		</ul>
	</div>
</div>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($processo->usuario_create) or !empty($processo->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($processo->usuario_create))
			<li><small>Criado por:</small> <span>{{$processo->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($processo->created_at)}}</small></span></li>
		@endif
		@if(!empty($processo->usuario_update))
			<li><small>Editado por:</small> <span>{{$processo->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($processo->updated_at)}}</small></span></li>
		@endif
	</ul>
	@endif
@endif
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush