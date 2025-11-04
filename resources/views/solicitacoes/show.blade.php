@extends('layouts.app')

@section('title', 'Solicitações - Exibir')

@push('styles')
    <style>
    	.texto-destacado{
    		border: 2px dashed rgba(0, 0, 0, .09);
    		padding: 6px 12px;
    		margin: 5px 0;
    		background-color: rgba(0, 0, 0, .03);
    		font-weight: normal;
    		font-size: 15px;
    	}
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('solicitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Exibir ]
	</div>
</div>

<h4 class="titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3 mt-4">
	<li><small>ID: </small><b>{{ formatoId($solicitacao->solicitacao_id, 2) }}</b></li>
	<li><small>Número da Solicitação: </small><b>{{ $solicitacao->solicitacao_numero }}</b></li>
	<li><small>Data da Solicitação: </small><b>{{ formatoData($solicitacao->solicitacao_data) }}</b></li>
	<li><small>Unidade Requisitante: </small><b>{{ $solicitacao->orgao->orgao_nome }}</b></li>
	@if($solicitacao->solicitacao_fornecedor_id != null)
	<li><small>Fornecedor: </small><b>{{ $solicitacao->fornecedor->fornecedor_nome }} [{{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $solicitacao->fornecedor->fornecedor_documento_cpf : $solicitacao->fornecedor->fornecedor_documento_cnpj }}]</b></li>
	@endif
	<li>
		<small>Tipo de Solicitação:</small>
        @if($solicitacao->solicitacao_tipo == '1')
            Aquisição
        @elseif($solicitacao->solicitacao_tipo == '2')
            Contratação
        @elseif($solicitacao->solicitacao_tipo == '3')
            Convênio
        @endif
    </li>

    @if($solicitacao->solicitacao_tipo == '3')
    <li><small>Tipo de Documento: </small><b>{{ $solicitacao->tipo_documento->tipo_documento_nome }}</b></li>
    <li><small>Número de Documento: </small><b>{{ $solicitacao->solicitacao_numero_documento_pagamento }}</b></li>
    <li><small>Valor: </small><b>{{ formatoValor($solicitacao->solicitacao_valor_pagamento) }}</b></li>
    <li><small>Observação: </small><b>{{ $solicitacao->solicitacao_observacao_pagamento }}</b></li>
    @else
    <li>
    	<small>Licitado:</small>
        @if($solicitacao->solicitacao_licitado == 1)
            <span class="badge badge-success">SIM</span>
        @else
            <span class="badge badge-danger">NÃO</span>
        @endif
    </li>
    @if($solicitacao->solicitacao_licitado)
	<li><small>Modalidade: </small><b>{{ $solicitacao->licitacao->modalidade->modalidade_nome }}</b></li>
	<li><small>Licitação: </small><b>{{ $solicitacao->licitacao->licitacao_numero }}</b></li>
	@endif
	<li>
		<small>Objeto: </small>
		<div class="texto-destacado">{{ $solicitacao->solicitacao_objeto }}.</div>
	</li>
	<li>
		<small>Justifica: </small>
		<div class="texto-destacado">{{ $solicitacao->solicitacao_justificativa }}.</div>
	</li>
	<li>
		<small>Local da Entrega: </small>
		<div class="texto-destacado">{{ $solicitacao->solicitacao_local_entrega }}.</div>
	</li>
	<li>
		<small>Demais Informações: </small>
		<div class="texto-destacado">{{ $solicitacao->solicitacao_demais_informacoes }}.</div>
	</li>
    @endif    
	<li>
		<small>Status:</small>
		@if($solicitacao->solicitacao_status == '1')
            <span class="badge badge-danger">{{ $solicitacao->status() }}</span>
        @elseif($solicitacao->solicitacao_status == '2')
            <span class="badge badge-warning">{{ $solicitacao->status() }}</span>
        @elseif($solicitacao->solicitacao_status == '3')
            <span class="badge badge-primary">{{ $solicitacao->status() }}</span>
        @elseif($solicitacao->solicitacao_status == '4')
            <span class="badge badge-secondary">{{ $solicitacao->status() }}</span>
        @elseif($solicitacao->solicitacao_status == '5')
            <span class="badge badge-success">{{ $solicitacao->status() }}</span>
        @endif
	</li>
	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Editar Solicitacao')
					@if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
					<a href="{{ route('solicitacoes.edit', ['solicitacao' => $solicitacao->solicitacao_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
					@else
					<a href="#" class="btn btn-warning btn-principal disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
					@endif
				@else
					<a href="#" class="btn btn-warning btn-principal disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
				@endcan
				<span class="px-1">|</span>
				<a href="{{ route('solicitacoes.create', ['modelo' => $solicitacao->solicitacao_id]) }}" class="btn btn-secondary btn-principal"><i class="fa fa-copy fa-fw"></i> Usar como Modelo</a>
			</li>
		</ul>
	</li>
</ul>

<div class="linha-divisor"></div>

@if($solicitacao->solicitacao_tipo != '3')
<div class="mb-3" id="itens">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Itens da Solicitação ({{ count($solicitacao->itens) }})</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Relação dos itens vínculados a solicitação</p>	
</div>

<div class="row" style="margin-top: -15px; margin-bottom: 25px;">
	<div class="col-md-12 text-right">
		@can('Adicionar Item de Solicitacao')
			@if($solicitacao->solicitacao_licitado == 1)
				@livewire('solicitacoes.vincular-licitacao', ['solicitacao' => $solicitacao])
			@else
				@if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
				<a class="btn btn-secondary btn-principal" href="{{ route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]) }}"><i class="fa fa-plus fa-fw"></i> Importar Itens</a> | 
				<a class="btn btn-success btn-principal" href="{{ route('solicitacoes.itens.create', ['solicitacao' => $solicitacao->solicitacao_id]) }}"><i class="fa fa-plus fa-fw"></i> Adicionar Item</a>
				@else
				<a class="btn btn-secondary btn-principal disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Importar Itens</a> | 
				<a class="btn btn-success btn-principal disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Adicionar Item</a>
				@endif
			@endif
		@else
			@if($solicitacao->solicitacao_licitado == 1)
			<button type="button" class="btn btn-primary btn-principal disabled" data-toggle="tooltip" data-placement="right" title="Vincular Itens da Licitação" disabled><i class="fa fa-check fa-fw"></i> Vincular Itens da Licitação</button>
			@else
			<a class="btn btn-secondary btn-principal disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Importar Itens</a> | 
				<a class="btn btn-success btn-principal disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Adicionar Item</a>
			@endif
		@endcan
	</div>
</div>

@livewire('solicitacoes.itens', ['solicitacao' => $solicitacao])
@endif

@if($solicitacao->processo)
<div class="linha-divisor"></div>

<h4 class="mb-0 titulo-card-body"><i class="fas fa-file-invoice fa-fw"></i> Informações do Processo Vínculado</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações do processo relacionado a esta solicitação</p>

<ul class="lista-exibir ml-3">
	<li><small>Número do Processo: </small><b>{{ $solicitacao->processo->processo_numero }}</b></li>
	<li><small>Data do Processo: </small><b>{{ formatoData($solicitacao->processo->processo_data) }}</b></li>
	<li>
		<small>Status:</small>
		@if($solicitacao->processo->solicitacao_status == '1')
            <span class="badge badge-warning">{{ $solicitacao->processo->status() }}</span>
        @elseif($solicitacao->processo->solicitacao_status == '2')
            <span class="badge badge-success">{{ $solicitacao->processo->status() }}</span>
        @elseif($solicitacao->processo->solicitacao_status == '3')
            <span class="badge badge-danger">{{ $solicitacao->processo->status() }}</span>
        @endif
	</li>
</ul>
@endif

<div class="linha-divisor"></div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-print fa-fw"></i> Área de Impressão</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Impressões disponíveis para este solicitacao</p>

<div class="row mt-3">
	<div class="col-md-7">
		<ul class="list-group">
			<li class="list-group-item">
				<a href="{{ route('solicitacoes.impressao', ['solicitacao' => $solicitacao->solicitacao_id]) }}" target="_blank"><h5 class="m-b-5">- Solicitação + Projeto</h5></a>
				<span id="passwordHelpBlock" class="form-text text-muted">Impressão dos documentos vínculados ao solicitação.</span>
			</li>
		</ul>
	</div>
</div>

@if(auth()->user()->admin)
	@if(!empty($solicitacao->usuario_create) or !empty($solicitacao->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($solicitacao->usuario_create))
			<li><small>Criado por:</small> <span>{{$solicitacao->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($solicitacao->created_at)}}</small></span></li>
		@endif
		@if(!empty($solicitacao->usuario_update))
			<li><small>Editado por:</small> <span>{{$solicitacao->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($solicitacao->updated_at)}}</small></span></li>
		@endif
	</ul>
	@endif
@endif
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){
    		window.livewire.on('openModalVincularLicitacao', () => {
				$('#exampleModalVincularLicitacao').modal('show');
			});
			window.livewire.on('closeModalVincularLicitacao', () => {
				$('#exampleModalVincularLicitacao').modal('hide');
			});

			window.addEventListener('retorno', event => {
				// $('#processo_solicitacao_id').append('<option selected value="'+event.detail.solicitacao.solicitacao_id+'">'+event.detail.solicitacao.solicitacao_numero+' - '+event.detail.solicitacao.solicitacao_data+' ['+event.detail.solicitacao.orgao_nome+']</option>');		
			});
    	});
    </script>
@endpush