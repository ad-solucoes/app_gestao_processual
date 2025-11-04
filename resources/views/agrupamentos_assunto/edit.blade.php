@extends('layouts.app')

@section('title', 'Agrupamentos de Assunto - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('agrupamentos_assunto.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Agrupamentos de Assunto - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Agrupamento de Assunto</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('agrupamentos_assunto.update', ['agrupamento_assunto' => $agrupamento_assunto->agrupamento_assunto_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="agrupamento_assunto_nome" class="col-sm-3 col-form-label text-right">Nome do Agrupamento de Assunto: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="agrupamento_assunto_nome" class="form-control" id="agrupamento_assunto_nome" value="{{ old('agrupamento_assunto_nome', $agrupamento_assunto->agrupamento_assunto_nome) }}">
			@error('agrupamento_assunto_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="agrupamento_assunto_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="agrupamento_assunto_status" class="custom-select" id="agrupamento_assunto_status">
				<option @if(old('agrupamento_assunto_status', $agrupamento_assunto->agrupamento_assunto_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('agrupamento_assunto_status', $agrupamento_assunto->agrupamento_assunto_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('agrupamentos_assunto.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){		
			$('#agrupamento_assunto_status').select2({
				language: 'pt-BR',
				theme: 'bootstrap4',
				allowClear: false
			});
		});
	</script>
@endpush