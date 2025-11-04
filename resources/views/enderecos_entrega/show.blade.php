@extends('layouts.app')

@section('title', 'Endereços de Entrega - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('enderecos_entrega.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Endereços de Entrega - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Endereço de Entrega</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($endereco_entrega->endereco_entrega_id, 2) }}</b></li>
	<li><small>Endereço de Entrega: </small><b>{{ $endereco_entrega->endereco_entrega_nome }}</b></li>
	<li><small>Órgão: </small><b>{{ $endereco_entrega->orgao->orgao_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($endereco_entrega->endereco_entrega_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('enderecos_entrega.edit', ['endereco_entrega' => $endereco_entrega->endereco_entrega_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Endereço de Entrega</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($endereco_entrega->usuario_create) or !empty($endereco_entrega->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($endereco_entrega->usuario_create))
			<li><small>Criado por:</small> <span>{{$endereco_entrega->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($endereco_entrega->created_at)}}</small></span></li>
		@endif
		@if(!empty($endereco_entrega->usuario_update))
			<li><small>Editado por:</small> <span>{{$endereco_entrega->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($endereco_entrega->updated_at)}}</small></span></li>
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