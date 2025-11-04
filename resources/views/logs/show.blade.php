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
		<a href="{{ route('logs.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Gerencial - Gerenciar Usuários - Logs de Atividade - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Exibindo Log de Atividade</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<ul class="lista-exibir ml-3">
	<li><small>#</small> <span>{{ $log->log_id }}</span></li>
	<li>
		<small>Tipo</small>
		@if($log->log_tipo == '1')
		<span>ATIVIDADES</span>
		@elseif($log->log_tipo == '2')
		<span>ERROS</span>
		@elseif($log->log_tipo == '3')
		<span>ACESSOS</span>
		@endif
	</li>
	<li><small>Data</small> <span>{{ formatoDataHoraCompleta($log->log_data) }}</span></li>
	<li><small>Descrição</small> <span>{{ $log->log_descricao }}</span></li>
	<li><small>Usuário</small> <span>{{ $log->usuario->name }}</span></li>
	<li><small>IP</small> <span>{{ $log->log_ip_origem }}</span></li>
</ul>
@endsection

@push('scripts')
<script type="text/javascript">
	$(function(){
		
	});
</script>
@endpush