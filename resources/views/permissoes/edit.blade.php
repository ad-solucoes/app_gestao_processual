@extends('layouts.app')

@section('title', 'Gerenciamentos - Permissões - Editar')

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
		<a href="{{ route('permissoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Gerenciamentos - Permissões - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Permissão</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('permissoes.update', ['permissao' => $permissao->id]) }}" method="post" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="name" class="col-sm-3 col-form-label text-right">Nome da Permissão <span class="requerido"></span></label>
		<div class="col-sm-6">
			<input type="text" name="name" class="form-control" value="{{ old('name', $permissao->name) }}" id="name">
			@error('name') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	
	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('permissoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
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