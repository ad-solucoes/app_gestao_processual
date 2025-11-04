@extends('layouts.app')

@section('title', 'Consultas - Solicitações')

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
		[ Consultas - Solicitações ]
	</div>
</div>

<div class="my-4">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-search fa-fw"></i> Consultando Solicitações</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações consultadas</p>
</div>

<form action="{{ route('consultas.impressao', ['consulta' => 'solicitacoes']) }}" method="post" target="_blank">
	@csrf

	<button class="btn btn-primary"><i class="fa fa-search fa-fw"></i> Consultar</button>
</form>	
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush