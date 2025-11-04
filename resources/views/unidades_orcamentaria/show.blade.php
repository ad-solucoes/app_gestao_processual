@extends('layouts.app')

@section('title', 'Unidades Orçamentária - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('unidades_orcamentaria.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Unidades Orçamentária - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Unidade Orçamentária</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($unidade_orcamentaria->unidade_orcamentaria_id, 2) }}</b></li>
	<li><small>Nome da Unidade Orçamentária: </small><b>{{ $unidade_orcamentaria->unidade_orcamentaria_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($unidade_orcamentaria->unidade_orcamentaria_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('unidades_orcamentaria.edit', ['unidade_orcamentaria' => $unidade_orcamentaria->unidade_orcamentaria_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Unidade Orçamentária</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($unidade_orcamentaria->usuario_create) or !empty($unidade_orcamentaria->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($unidade_orcamentaria->usuario_create))
			<li><small>Criado por:</small> <span>{{$unidade_orcamentaria->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($unidade_orcamentaria->created_at)}}</small></span></li>
		@endif
		@if(!empty($unidade_orcamentaria->usuario_update))
			<li><small>Editado por:</small> <span>{{$unidade_orcamentaria->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($unidade_orcamentaria->updated_at)}}</small></span></li>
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