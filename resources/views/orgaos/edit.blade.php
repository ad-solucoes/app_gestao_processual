@extends('layouts.app')

@section('title', 'Órgãos - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('orgaos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Órgãos - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Órgão</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('orgaos.update', ['orgao' => $orgao->orgao_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="orgao_nome" class="col-sm-3 col-form-label text-right">Nome do Órgão: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="orgao_nome" class="form-control" id="orgao_nome" value="{{ old('orgao_nome', $orgao->orgao_nome) }}">
			@error('orgao_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="orgao_sigla" class="col-sm-3 col-form-label text-right">Sigla: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="orgao_sigla" class="form-control" id="orgao_sigla" value="{{ old('orgao_sigla', $orgao->orgao_sigla) }}">
			@error('orgao_sigla') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="orgao_endereco" class="col-sm-3 col-form-label text-right">Endereço: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="orgao_endereco" class="form-control" id="orgao_endereco" cols="30" rows="3">{{ old('orgao_endereco', $orgao->orgao_endereco) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">255</span> caracteres restantes.</div>
			@error('orgao_endereco') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="orgao_requisitante" class="col-sm-3 col-form-label text-right">Unidade Requisitante ?</label>
		<div class="form-item col-sm-6">
			<select name="orgao_requisitante" class="custom-select select2_single" id="orgao_requisitante">
				<option @if(old('orgao_requisitante', $orgao->orgao_requisitante) == 0) selected @endif value="0" selected>Não</option>
				<option @if(old('orgao_requisitante', $orgao->orgao_requisitante) == 1) selected @endif value="1">Sim</option>
			</select>
			@error('orgao_requisitante') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row requisitantes" style="display: @if(old('orgao_requisitante', $orgao->orgao_requisitante) == 1) flex @else none @endif">
		<label for="orgao_gestor_nome" class="col-sm-3 col-form-label text-right">Nome do Gestor: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="orgao_gestor_nome" class="form-control" id="orgao_gestor_nome" value="{{ old('orgao_gestor_nome', $orgao->orgao_gestor_nome) }}">
			@error('orgao_gestor_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row requisitantes" style="display: @if(old('orgao_requisitante', $orgao->orgao_requisitante) == 1) flex @else none @endif">
		<label for="orgao_funcao" class="col-sm-3 col-form-label text-right">Função do Gestor: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="orgao_funcao" class="form-control" id="orgao_funcao" value="{{ old('orgao_funcao', $orgao->orgao_funcao) }}">
			@error('orgao_funcao') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row requisitantes" style="display: @if(old('orgao_requisitante', $orgao->orgao_requisitante) == 1) flex @else none @endif">
		<label for="orgao_portaria_numero" class="col-sm-3 col-form-label text-right">Nº da Portaria: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="orgao_portaria_numero" class="form-control" id="orgao_portaria_numero" value="{{ old('orgao_portaria_numero', $orgao->orgao_portaria_numero) }}">
			@error('orgao_portaria_numero') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="orgao_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="orgao_status" class="custom-select select2_single" id="orgao_status">
				<option @if(old('orgao_status', $orgao->orgao_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('orgao_status', $orgao->orgao_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('orgaos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){
			$('#orgao_requisitante').on('change', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.requisitantes').css('display', 'flex');
					$('.orgaos').addClass('form-item');
				}else{
					$('.requisitantes').css('display', 'none');
					$('.orgaos').removeClass('form-item');
				}
			});
		});
	</script>
@endpush