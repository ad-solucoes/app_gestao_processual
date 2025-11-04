@extends('layouts.app')

@section('title', 'Logs de Atividade')

@section('sidebar')
@include('layouts.menu')
@endsection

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
        [ Logs de Atividade de Usuário ]
    </div>
</div>

<div class="my-4">
    <h4 class="mb-0 titulo-card-body"><i class="fa fa-list fa-fw"></i> Listando Logs de Atividade de Usuário</h4>
    <p class="mt-0 text-muted subtitulo-card-body">- Informações geradas</p>
</div>

@livewire('logs-atividade-usuario-listagens')

@endsection
