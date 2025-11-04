@extends('layouts.app')

@section('title', 'Modalidades - Adicionar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('modalidades.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Modalidades - Adicionar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Adicionando Modalidade</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('modalidades.store') }}" method="post" class="form-padrao" autocomplete="off">
	@csrf

	<div class="form-group row">
		<label for="modalidade_nome" class="col-sm-3 col-form-label text-right">Nome da Modalidade: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<input type="text" name="modalidade_nome" class="form-control" id="modalidade_nome" value="{{ old('modalidade_nome') }}">
			@error('modalidade_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	
	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Adicionar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('modalidades.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){

		});
	</script>
@endpush