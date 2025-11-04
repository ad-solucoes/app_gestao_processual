@extends('layouts.app')

@section('title', 'Fontes de Recurso - Editar')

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
		[ Cadastros - Fontes de Recurso - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Fonte de Recurso</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('fontes_recurso.update', ['fonte_recurso' => $fonte_recurso->fonte_recurso_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="fonte_recurso_nome" class="col-sm-3 col-form-label text-right">Nome da Fonte de Recurso: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="fonte_recurso_nome" class="form-control" id="fonte_recurso_nome" value="{{ old('fonte_recurso_nome', $fonte_recurso->fonte_recurso_nome) }}">
			@error('fonte_recurso_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row">
		<label for="fonte_recurso_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="fonte_recurso_orgao_id" class="custom-select select2" id="fonte_recurso_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('fonte_recurso_orgao_id', $fonte_recurso->fonte_recurso_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('fonte_recurso_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="fonte_recurso_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row mt-5">
		<label for="fonte_recurso_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="fonte_recurso_status" class="custom-select select2_single" id="fonte_recurso_status">
				<option @if(old('fonte_recurso_status', $fonte_recurso->fonte_recurso_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('fonte_recurso_status', $fonte_recurso->fonte_recurso_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('fontes_recurso.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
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