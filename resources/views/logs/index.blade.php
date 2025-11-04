@extends('layouts.app')

@section('title', 'Dashboard Gerencial')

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
		[ Gerencial - Gerenciar Usuários - Logs de Atividade ]
	</div>
</div>

<div class="my-4">
	<div class="row">
		<div class="col-md-8">
			<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Logs de Atividade</h4>
			<p class="mt-0 text-muted subtitulo-card-body">- Informações geradas</p>
		</div>
		<div class="col-md-4 text-right">
			<form class="form-inline" action="{{ route('logs_atividade.destroy') }}" method="post">
				@csrf
				@method('DELETE')

				<label for="dias">Período: </label>
				<div class="input-group" style="width: 100%;">
					<select name="dias" class="custom-select" id="dias">
						<option value="">Selecione...</option>
						<option @if(old('dias') == '30') selected @endif value="30">30 dias</option>
						<option @if(old('dias') == '60') selected @endif value="60">60 dias</option>
						<option @if(old('dias') == '90') selected @endif value="90">90 dias</option>
						<option @if(old('dias') == '120') selected @endif value="120">120 dias</option>
					</select>
					<div class="input-group-append">
						<button class="btn btn-outline-danger" type="button" id="button-addon2">Deletar Logs</button>
					</div>
				</div>
				@error('dias') <span style="color: red">{{ $message }}</span>@enderror
			</form>
		</div>
	</div>
</div>

@livewire('logs-atividade.listagens')

@endsection

@push('scripts')
<script type="text/javascript">
	$(function(){
		
	});
</script>
@endpush