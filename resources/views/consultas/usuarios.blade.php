@extends('layouts.app')

@section('title', 'Consultas - Usuários')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('home') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar ao Dashboard</a>
	</div>
	<div class="col-6 text-right">
		[ Consultas - Usuários ]
	</div>
</div>

<div class="my-4">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-search fa-fw"></i> Consultando Usuários</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações consultadas</p>
</div>

<div class="row mt-4">
	<div class="col-3">
		<div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
			<a class="nav-link @if($tipo == 'logs') active @endif" href="{{ route('consultas.usuarios', ['tipo' => 'logs']) }}">Logs de Atividade</a>
			<a class="nav-link @if($tipo == 'acessos') active @endif" href="{{ route('consultas.usuarios', ['tipo' => 'acessos']) }}">Listagem de Acessos</a>
		</div>
	</div>
	<div class="col-9">
		<div class="tab-content" id="v-pills-tabContent">
			<div class="tab-pane fade @if($tipo == 'logs') show active @endif" id="v-pills-logs" role="tabpanel" aria-labelledby="v-pills-logs-tab">
				<h5 class="mb-0 titulo-card-body">#> Logs de Atividade</h5>
				
				<form class="mt-5" action="{{ route('consultas.impressao', ['consulta' => 'usuarios']) }}" method="post" target="_blank">
					@csrf

					<input type="hidden" name="tipo" value="logs">
					<button class="btn btn-primary"><i class="fa fa-search fa-fw"></i> Consultar</button>
				</form>	
			</div>

			<div class="tab-pane fade @if($tipo == 'acessos') show active @endif" id="v-pills-acessos" role="tabpanel" aria-labelledby="v-pills-acessos-tab">
				<h5 class="mb-0 titulo-card-body">#> Listagem de Acessos</h5>

				<form class="mt-5" action="{{ route('consultas.impressao', ['consulta' => 'usuarios']) }}" method="post" target="_blank">
					@csrf

					<input type="hidden" name="tipo" value="acessos">
					<button class="btn btn-primary"><i class="fa fa-search fa-fw"></i> Consultar</button>
				</form>	
			</div>
		</div>
	</div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush