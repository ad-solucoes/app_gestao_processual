@extends('layouts.app')

@section('title', 'Projetos/Atividades - Editar')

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
		[ Cadastros - Projetos/Atividades - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Projeto/Atividade</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('projetos_atividade.update', ['projeto_atividade' => $projeto_atividade->projeto_atividade_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="projeto_atividade_codigo" class="col-sm-3 col-form-label text-right">Código: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="projeto_atividade_codigo" class="form-control" id="projeto_atividade_codigo" value="{{ old('projeto_atividade_codigo', $projeto_atividade->projeto_atividade_codigo) }}">
			@error('projeto_atividade_codigo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="projeto_atividade_nome" class="col-sm-3 col-form-label text-right">Nome do Projeto/Atividade: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="projeto_atividade_nome" class="form-control" id="projeto_atividade_nome" value="{{ old('projeto_atividade_nome', $projeto_atividade->projeto_atividade_nome) }}">
			@error('projeto_atividade_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row">
		<label for="projeto_atividade_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<select name="projeto_atividade_orgao_id" class="custom-select select2" id="projeto_atividade_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('projeto_atividade_orgao_id', $projeto_atividade->projeto_atividade_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('projeto_atividade_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="projeto_atividade_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row mt-5">
		<label for="projeto_atividade_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="projeto_atividade_status" class="custom-select select2_single" id="projeto_atividade_status">
				<option @if(old('projeto_atividade_status', $projeto_atividade->projeto_atividade_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('projeto_atividade_status', $projeto_atividade->projeto_atividade_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('projetos_atividade.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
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