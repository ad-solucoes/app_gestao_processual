@extends('layouts.app')

@section('title', 'Gerenciamentos - Usuários')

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
		<a href="{{ route('home') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar ao Dashboard</a>
	</div>
	<div class="col-6 text-right">
		[ Gerenciamentos - Usuários - Listagem ]
	</div>
</div>

<div class="mt-4">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Usuários</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações cadastradas</p>
</div>

<div class="row" style="margin-top: -15px; margin-bottom: 25px;">
	<div class="col-md-12 text-right">
		<a class="btn btn-success btn-principal" href="{{ route('usuarios.create') }}"><i class="fa fa-plus fa-fw"></i> Adicionar Usuário</a>
	</div>
</div>

@livewire('usuarios.listagens')

@endsection

@push('scripts')
<script type="text/javascript">
	$(function(){
		
	});
</script>
@endpush