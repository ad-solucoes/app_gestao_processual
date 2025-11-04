@extends('layouts.app')

@section('title', 'Licitações - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('licitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Licitações - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Licitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($licitacao->licitacao_id, 2) }}</b></li>
	<li><small>Data Início: </small><b>{{ formatoData($licitacao->licitacao_data_inicio) }}</b></li>
	<li><small>Órgão: </small><b>{{ $licitacao->licitacao_orgao_id != null ? $licitacao->orgao->orgao_nome : 'Todos os Órgãos' }}</b></li>
	<li><small>Fornecedor: </small><b>{{ $licitacao->fornecedor->fornecedor_nome }}</b></li>
	<li><small>Representante | Nome: </small><b>{{ $licitacao->licitacao_representante_nome }}</b></li>
	<li><small>Representante | CPF nº: </small><b>{{ $licitacao->licitacao_representante_cpf }}</b></li>
	<li><small>Representante | RG nº: </small><b>{{ $licitacao->licitacao_representante_rg }}</b></li>
	<li><small>Modalidade: </small><b>{{ $licitacao->modalidade->modalidade_nome }}</b></li>
	<li><small>Número: </small><b>{{ $licitacao->licitacao_numero }}</b></li>
	<li><small>Ata nº/Ano: </small><b>{{ $licitacao->licitacao_ata_numero_ano }}</b></li>
	<li><small>Data Término: </small><b>{{ formatoData($licitacao->licitacao_data_termino) }}</b></li>
	@if($licitacao->licitacao_contrato_upload)
	<li><small>Contrato: </small><a class="btn btn-link btn-sm" href="{{ url('storage/contratos/'.$licitacao->licitacao_contrato_upload) }}" target="_blank"><i class="fa fa-print fa-fw"></i> Imprimir PDF da Cópia do Contrato</a> | <a class="btn btn-danger btn-sm" href="{{ route('licitacoes.excluir_copia', ['licitacao' => $licitacao->licitacao_id, 'fonte' => 'show']) }}"><i class="fa fa-trash fa-fw"></i> Excluir Cópia</a></li>
	@endif
	<li>
		<small>Status:</small>
		@if($licitacao->licitacao_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Editar Licitacao')
				<a href="{{ route('licitacoes.edit', ['licitacao' => $licitacao->licitacao_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Licitação</a>
				@else
				<a href="#" class="btn btn-warning btn-principal disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Licitação</a>
				@endcan
			</li>
		</ul>
	</li>
</ul>

<div class="linha-divisor"></div>

<div class="mb-3" id="itens">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Itens da Licitação ({{ count($licitacao->itens) }})</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações cadastradas</p>	
</div>

<div class="row" style="margin-top: -15px; margin-bottom: 25px;">
	<div class="col-md-12 text-right">
		@can('Adicionar Item de Licitacao')
		<a class="btn btn-secondary" href="{{ route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]) }}"><i class="fa fa-plus fa-fw"></i> Importar Itens</a> | 
		<a class="btn btn-success" href="{{ route('licitacoes.itens.create', ['licitacao' => $licitacao->licitacao_id]) }}"><i class="fa fa-plus fa-fw"></i> Adicionar Item</a>
		@else
		<a class="btn btn-secondary disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Importar Itens</a> | 
		<a class="btn btn-success disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Adicionar Item</a>
		@endcan
	</div>
</div>

@livewire('licitacoes.itens', ['licitacao' => $licitacao])

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($licitacao->usuario_create) or !empty($licitacao->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($licitacao->usuario_create))
			<li><small>Criado por:</small> <span>{{$licitacao->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($licitacao->created_at)}}</small></span></li>
		@endif
		@if(!empty($licitacao->usuario_update))
			<li><small>Editado por:</small> <span>{{$licitacao->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($licitacao->updated_at)}}</small></span></li>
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