@extends('layouts.app')

@section('title', 'Licitações - Importação - Exibir')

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
		<a href="{{ route('licitacoes.import', ['licitacao' => $licitacao->licitacao_id]) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Licitações - Importação - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Item de Importação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($temp->li_id, 2) }}</b></li>
	<li><small>Item: </small><b>{{ $temp->li_item }}</b></li>
	<li>
		<small>Descrição do Objeto: </small>
		<div class="texto-destacado">{{ $temp->li_objeto }}</div>
	</li>
	<li>
		<small>Unidade: </small>
		<div class="texto-destacado">{{ $temp->li_unidade ?? '-' }}</div>
	</li>
	<li>
		<small>Marca: </small>
		<div class="texto-destacado">{{ $temp->li_marca ?? '-' }}</div>
	</li>
	<li>
		<small>Modelo: </small>
		<div class="texto-destacado">{{ $temp->li_modelo ?? '-' }}</div>
	</li>
	<li><small>Quantidade: </small><b>{{ $temp->li_quantidade }}</b></li>
	<li><small>Valor Unitário: </small><b>{{ formatoValor($temp->li_valor_unitario) }}</b></li>
	<li><small>Total: </small><b>{{ formatoValor($temp->li_quantidade * $temp->li_valor_unitario) }}</b></li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('licitacoes.temps.edit', ['licitacao' => $licitacao->licitacao_id, 'temp' => $temp->li_id]) }}" class="btn btn-warning btn-sm"><i class="fa fa-pencil-alt fa-fw"></i> Editar Item de Importação</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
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