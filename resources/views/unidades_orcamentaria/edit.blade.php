@extends('layouts.app')

@section('title', 'Unidades Orçamentária - Editar')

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
		[ Cadastros - Unidades Orçamentária - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Unidade Orçamentária</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('unidades_orcamentaria.update', ['unidade_orcamentaria' => $unidade_orcamentaria->unidade_orcamentaria_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="unidade_orcamentaria_codigo" class="col-sm-3 col-form-label text-right">Código: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="unidade_orcamentaria_codigo" class="form-control" id="unidade_orcamentaria_codigo" value="{{ old('unidade_orcamentaria_codigo', $unidade_orcamentaria->unidade_orcamentaria_codigo) }}">
			@error('unidade_orcamentaria_codigo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="unidade_orcamentaria_nome" class="col-sm-3 col-form-label text-right">Nome da Unidade Orçamentária: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="unidade_orcamentaria_nome" class="form-control" id="unidade_orcamentaria_nome" value="{{ old('unidade_orcamentaria_nome', $unidade_orcamentaria->unidade_orcamentaria_nome) }}">
			@error('unidade_orcamentaria_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row">
		<label for="unidade_orcamentaria_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<select name="unidade_orcamentaria_orgao_id" class="custom-select select2" id="unidade_orcamentaria_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('unidade_orcamentaria_orgao_id', $unidade_orcamentaria->unidade_orcamentaria_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('unidade_orcamentaria_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="unidade_orcamentaria_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row mt-5">
		<label for="unidade_orcamentaria_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="unidade_orcamentaria_status" class="custom-select select2_single" id="unidade_orcamentaria_status">
				<option @if(old('unidade_orcamentaria_status', $unidade_orcamentaria->unidade_orcamentaria_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('unidade_orcamentaria_status', $unidade_orcamentaria->unidade_orcamentaria_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('unidades_orcamentaria.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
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