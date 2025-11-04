@extends('layouts.app')

@section('title', 'Gerenciamentos - Usuários - Adicionar')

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
		[ Gerenciamentos - Usuários - Adicionar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Adicionando Usuário</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('usuarios.store') }}" method="post" autocomplete="off">
	@csrf

	<div class="form-group row">
		<label for="name" class="col-sm-3 col-form-label text-right">Nome do Usuário <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="name" class="form-control" value="{{ old('name') }}" id="name">
			@error('name') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="email" class="col-sm-3 col-form-label text-right">E-mail <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="email" class="form-control" value="{{ old('email') }}" id="email">
			@error('email') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="contato" class="col-sm-3 col-form-label text-right">Contato <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="contato" class="form-control campoContato" value="{{ old('contato') }}" id="contato">
			@error('contato') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="admin" class="col-sm-3 col-form-label text-right">Administrador ?</label>
		@if(old('admin', 0) == 1)
		<div class="col-sm-6">
		@else
		<div class="admin form-item col-sm-6">
		@endif
			<select name="admin" class="custom-select select2_single" id="admin">
				<option @if(old('admin') == 0) selected @endif value="0" selected>Não</option>
				<option @if(old('admin') == 1) selected @endif value="1">Sim</option>
			</select>
		</div>
	</div>

	<div class="form-group row orgaos" style="display: @if(old('admin', 0) == 1) none @else flex @endif">
		<label for="orgao_id" class="col-sm-3 col-form-label text-right">Órgão</label>
		<div class="col-sm-6">
			<select name="orgao_id" class="custom-select select2" id="orgao_id">
				<option value="">- Selecione... -</option>
				@foreach($orgaos as $orgao)
					<option @if(old('orgao_id') == $orgao->orgao_id) selected @endif value="{{$orgao->orgao_id}}">{{$orgao->orgao_nome}}</option>
				@endforeach
			</select>
			@error('orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Adicionar Registro</button>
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
				$('.admin').removeClass('form-item');
			}else{
				$('.orgaos').css('display', 'flex');
				$('.admin').addClass('form-item');
			}
		});
	});
</script>
@endpush