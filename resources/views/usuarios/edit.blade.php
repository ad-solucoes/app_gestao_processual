@extends('layouts.app')

@section('title', 'Gerenciamentos - Usuários - Editar')

@push('styles')
<style type="text/css">

</style>
@endpush

@section('sidebar')
@include('layouts.menu')
@endsection

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('usuarios.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Gerenciamentos - Usuários - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Usuário</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('usuarios.update', ['usuario' => $usuario->id]) }}" method="post" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="name" class="col-sm-3 col-form-label text-right">Nome do Usuário <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}" id="name">
			@error('name') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="email" class="col-sm-3 col-form-label text-right">E-mail <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" id="email">
			@error('email') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="contato" class="col-sm-3 col-form-label text-right">Contato <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="contato" class="form-control campoContato" value="{{ old('contato', $usuario->contato) }}" id="contato">
			@error('contato') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="admin" class="col-sm-3 col-form-label text-right">Administrador ?</label>
		<div class="form-item col-sm-6">
			<select name="admin" class="custom-select select2_single" id="admin">
				<option @if(old('admin', $usuario->admin) == 0) selected @endif value="0" selected>Não</option>
				<option @if(old('admin', $usuario->admin) == 1) selected @endif value="1">Sim</option>
			</select>
		</div>
	</div>

	<div class="form-group row orgaos" style="display: @if(old('admin', $usuario->admin) == 1) none @else flex @endif;">
		<label for="orgao_id" class="col-sm-3 col-form-label text-right">Órgão</label>
		<div class="form-item col-sm-6">
			<select name="orgao_id" class="custom-select select2" id="orgao_id">
				<option value="">- Selecione... -</option>
				@foreach($orgaos as $orgao)
					<option @if(old('orgao_id', $usuario->orgao_id) == $orgao->orgao_id) selected @endif value="{{$orgao->orgao_id}}">{{$orgao->orgao_nome}}</option>
				@endforeach
			</select>
			@error('orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="status" class="col-sm-3 col-form-label text-right">Status</label>
		<div class="col-sm-6">
			<select name="status" class="custom-select select2_single" id="status">
				<option @if(old('status', $usuario->status) == '1') selected @endif value="1">Ativo</option>
				<option @if(old('status', $usuario->status) == '2') selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>
	
	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('usuarios.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
<script type="text/javascript">
	$(function(){
		$('#admin').on('change', function(){
			var id = $(this).val();

			if(id == '1'){
				$('.orgaos').css('display', 'none');
			}else{
				$('.orgaos').css('display', 'flex');
			}
		});
	});
</script>
@endpush