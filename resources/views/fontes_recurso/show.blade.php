@extends('layouts.app')

@section('title', 'Fontes de Recurso - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('fontes_recurso.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Fontes de Recurso - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Fonte de Recurso</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($fonte_recurso->fonte_recurso_id, 2) }}</b></li>
	<li><small>Nome da Fonte de Recurso: </small><b>{{ $fonte_recurso->fonte_recurso_nome }}</b></li>
	<li><small>Órgão: </small><b>{{ $fonte_recurso->orgao->orgao_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($fonte_recurso->fonte_recurso_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('fontes_recurso.edit', ['fonte_recurso' => $fonte_recurso->fonte_recurso_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Fonte de Recurso</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($fonte_recurso->usuario_create) or !empty($fonte_recurso->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($fonte_recurso->usuario_create))
			<li><small>Criado por:</small> <span>{{$fonte_recurso->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($fonte_recurso->created_at)}}</small></span></li>
		@endif
		@if(!empty($fonte_recurso->usuario_update))
			<li><small>Editado por:</small> <span>{{$fonte_recurso->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($fonte_recurso->updated_at)}}</small></span></li>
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