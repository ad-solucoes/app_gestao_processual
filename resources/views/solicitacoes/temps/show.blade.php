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
		<a href="{{ route('solicitacoes.import', ['solicitacao' => $solicitacao->solicitacao_id]) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Importações - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Item de Importação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($temp->si_id, 2) }}</b></li>
	<li><small>Item: </small><b>{{ $temp->si_item }}</b></li>
	<li>
		<small>Descrição do Objeto: </small>
		<div class="texto-destacado">{{ $temp->si_objeto }}</div>
	</li>
	<li>
		<small>Unidade: </small>
		<div class="texto-destacado">{{ $temp->si_unidade ?? '-' }}</div>
	</li>
	<li>
		<small>Marca: </small>
		<div class="texto-destacado">{{ $temp->si_marca ?? '-' }}</div>
	</li>
	<li>
		<small>Modelo: </small>
		<div class="texto-destacado">{{ $temp->si_modelo ?? '-' }}</div>
	</li>
	<li><small>Quantidade: </small><b>{{ $temp->si_quantidade }}</b></li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('solicitacoes.temps.edit', ['solicitacao' => $solicitacao->solicitacao_id, 'temp' => $temp->si_id]) }}" class="btn btn-warning btn-sm"><i class="fa fa-pencil-alt fa-fw"></i> Editar Importação</a></li>
		</ul>
	</li>
</ul>
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){
    		//
    	});
    </script>
@endpush