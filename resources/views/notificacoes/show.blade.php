@extends('layouts.app')

@section('title', 'Notificações - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('notificacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Notificações - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Notificação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($notificacao->id, 2) }}</b></li>
	<li><small>Data: </small><b>{{ formatoDataHoraCompleta($notificacao->created_at) }}</b></li>
	<li><small>Título: </small><b><i class="text-{{ $notificacao->type ?? null }} {{ $notificacao->data->icon ?? null }}"></i> {{ $notificacao->data->title ?? null }}</b></li>
	<li><small>Descrição: </small><b>{{ $notificacao->data->description ?? null }}</b></li>
	<li><small>URL: </small><b><a href="{{ $notificacao->data->url ?? null }}" target="_blank"><i class="fa fa-link"></i></a></b></li>
	<li>
		<small>Lida:</small>
		@if($notificacao->read_at != null)
		<span class="badge badge-success">Sim</span>
		<b>{{ formatoDataHoraCompleta($notificacao->read_at) }}</b>
		@else
		<span class="badge badge-danger">Não</span>
		@endif
	</li>
	<li><small>Usuário: </small></li>
</ul>
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush