@extends('layouts.app')

@section('title', 'Projetos/Atividades - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('projetos_atividade.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Projetos/Atividades - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Projeto/Atividade</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($projeto_atividade->projeto_atividade_id, 2) }}</b></li>
	<li><small>Nome do Projeto/Atividade: </small><b>{{ $projeto_atividade->projeto_atividade_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($projeto_atividade->projeto_atividade_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('projetos_atividade.edit', ['projeto_atividade' => $projeto_atividade->projeto_atividade_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Projeto/Atividade</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($projeto_atividade->usuario_create) or !empty($projeto_atividade->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($projeto_atividade->usuario_create))
			<li><small>Criado por:</small> <span>{{$projeto_atividade->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($projeto_atividade->created_at)}}</small></span></li>
		@endif
		@if(!empty($projeto_atividade->usuario_update))
			<li><small>Editado por:</small> <span>{{$projeto_atividade->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($projeto_atividade->updated_at)}}</small></span></li>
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