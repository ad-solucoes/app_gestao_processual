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
		<a href="{{ route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Itens - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($item->si_id, 2) }}</b></li>
	<li><small>Item: </small><b>{{ $item->si_item }}</b></li>
	<li>
		<small>Descrição do Objeto: </small>
		<div class="texto-destacado">{{ $item->si_objeto }}</div>
	</li>
	<li>
		<small>Unidade: </small>
		<div class="texto-destacado">{{ $item->si_unidade ?? '-' }}</div>
	</li>
	<li>
		<small>Marca: </small>
		<div class="texto-destacado">{{ $item->si_marca ?? '-' }}</div>
	</li>
	<li>
		<small>Modelo: </small>
		<div class="texto-destacado">{{ $item->si_modelo ?? '-' }}</div>
	</li>
	<li><small>Quantidade: </small><b>{{ $item->si_quantidade }}</b></li>
	@if($solicitacao->solicitacao_licitado == 1)
	<li><small>Valor Unitário: </small><b>{{ formatoValor($item->si_valor_unitario) }}</b></li>
	<li><small>Total: </small><b>{{ formatoValor($item->si_quantidade * $item->si_valor_unitario) }}</b></li>
	@endif

	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Adicionar Item de Solicitacao')
				@if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
				<a href="{{ route('solicitacoes.edit', ['solicitacao' => $solicitacao->solicitacao_id]) }}" class="btn btn-warning btn-sm"><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
				@else
				<a href="#" class="btn btn-warning btn-sm disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
				@endif
				@else
				<a href="#" class="btn btn-warning btn-sm disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Solicitação</a>
				@endif
			</li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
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

    	});
    </script>
@endpush