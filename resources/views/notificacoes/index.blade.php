@extends('layouts.app')

@section('title', 'Notificações')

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
		[ Cadastros - Notificações - Listagem ]
	</div>
</div>

<div class="my-4">
	<div class="row">
		<div class="col-md-6">
			<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Notificações</h4>
			<p class="mt-0 text-muted subtitulo-card-body">- Informações cadastradas</p>
		</div>
		<div class="col-md-6 text-right">
		</div>
	</div>	
</div>

@livewire('notificacoes.listagens')
	
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){
    		//
    	});
    </script>
@endpush