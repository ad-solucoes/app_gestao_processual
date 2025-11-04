@extends('layouts.app')

@section('title', 'Assuntos - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('assuntos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Assuntos - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Assunto</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($assunto->assunto_id, 2) }}</b></li>
	<li><small>Assunto: </small><b>{{ $assunto->assunto_nome }}</b></li>
	<li><small>Agrupamento: </small><b>{{ $assunto->agrupamento_assunto->agrupamento_assunto_nome }}</b></li>
	<li><small>Órgão: </small><b>{{ $assunto->orgao->orgao_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($assunto->assunto_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('assuntos.edit', ['assunto' => $assunto->assunto_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Assunto</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($assunto->usuario_create) or !empty($assunto->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($assunto->usuario_create))
			<li><small>Criado por:</small> <span>{{$assunto->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($assunto->created_at)}}</small></span></li>
		@endif
		@if(!empty($assunto->usuario_update))
			<li><small>Editado por:</small> <span>{{$assunto->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($assunto->updated_at)}}</small></span></li>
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