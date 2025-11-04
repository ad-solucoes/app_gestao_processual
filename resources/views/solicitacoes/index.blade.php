@extends('layouts.app')

@section('title', 'Solicitações')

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
		[ Movimentações - Solicitações - Listagem ]
	</div>
</div>

<div class="mt-4">
	<h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Solicitações</h4>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações cadastradas</p>
</div>

<div class="row" style="margin-top: -15px; margin-bottom: 25px;">
	<div class="col-md-12 text-right">
		@can('Adicionar Solicitacao')
		<a class="btn btn-success btn-principal" href="{{ route('solicitacoes.create') }}"><i class="fa fa-plus fa-fw"></i> Adicionar Solicitação</a>
		@else
		<a class="btn btn-success btn-principal disabled" href="#" disabled><i class="fa fa-plus fa-fw"></i> Adicionar Solicitação</a>
		@endcan
	</div>
</div>

@livewire('solicitacoes.listagens')
	
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush