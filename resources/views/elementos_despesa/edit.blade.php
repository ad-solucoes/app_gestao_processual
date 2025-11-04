@extends('layouts.app')

@section('title', 'Elementos de Despesa - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('elementos_despesa.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Elementos de Despesa - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Elemento de Despesa</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('elementos_despesa.update', ['elemento_despesa' => $elemento_despesa->elemento_despesa_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="elemento_despesa_codigo" class="col-sm-3 col-form-label text-right">Código: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="elemento_despesa_codigo" class="form-control campoElementoDespesa" id="elemento_despesa_codigo" value="{{ old('elemento_despesa_codigo', $elemento_despesa->elemento_despesa_codigo) }}">
			@error('elemento_despesa_codigo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="elemento_despesa_nome" class="col-sm-3 col-form-label text-right">Nome do Elemento de Despesa: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="elemento_despesa_nome" class="form-control" id="elemento_despesa_nome" value="{{ old('elemento_despesa_nome', $elemento_despesa->elemento_despesa_nome) }}">
			@error('elemento_despesa_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="elemento_despesa_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="elemento_despesa_status" class="custom-select select2_single" id="elemento_despesa_status">
				<option @if(old('elemento_despesa_status', $elemento_despesa->elemento_despesa_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('elemento_despesa_status', $elemento_despesa->elemento_despesa_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('elementos_despesa.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){
			//
		});
	</script>
@endpush