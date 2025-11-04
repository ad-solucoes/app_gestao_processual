@extends('layouts.app')

@section('title', 'Subelementos de Despesa - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('subelementos_despesa.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Subelementos de Despesa - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Subelemento de Despesa</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($subelemento_despesa->subelemento_despesa_id, 2) }}</b></li>
	<li><small>Nome do Subelemento de Despesa: </small><b>{{ $subelemento_despesa->subelemento_despesa_nome }}</b></li>
	<li>
		<small>Status:</small>
		@if($subelemento_despesa->subelemento_despesa_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li><a href="{{ route('subelementos_despesa.edit', ['subelemento_despesa' => $subelemento_despesa->subelemento_despesa_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Subelemento de Despesa</a></li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($subelemento_despesa->usuario_create) or !empty($subelemento_despesa->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($subelemento_despesa->usuario_create))
			<li><small>Criado por:</small> <span>{{$subelemento_despesa->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($subelemento_despesa->created_at)}}</small></span></li>
		@endif
		@if(!empty($subelemento_despesa->usuario_update))
			<li><small>Editado por:</small> <span>{{$subelemento_despesa->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($subelemento_despesa->updated_at)}}</small></span></li>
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