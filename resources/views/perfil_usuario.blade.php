@extends('layouts.app')

@section('title', 'Perfil do Usuário')

@section('sidebar')
@include('layouts.menu')
@endsection

@section('content')
<div class="row area-identificacao">
    <div class="col-6">
        <a href="{{ route('home') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar ao Dashboard</a>
    </div>
    <div class="col-6 text-right">
        [ Perfil do Usuário ]
    </div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fas fa-user fa-fw"></i> Informações do Seu Perfil</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Dados relevantes sobre seu usuário :)</p>

<ul class="lista-exibir ml-5">
    <li><small>Nome do Usuário:</small> <b>{{ auth()->user()->name }}</b></li>
    <li><small>E-mail:</small> <b>{{ auth()->user()->email }}</b></li>
    @if(auth()->user()->orgao_id)
        <li><small>Órgão:</small> <span>{{ auth()->user()->orgao->orgao_nome }}</span></li>
    @endif
    @if(!auth()->user()->admin)
        <li><small>Perfil:</small> <span>Unidade Requisitante</span></li>
    @else
        <li><small>Perfil:</small> <span>Administrador</span></li>
    @endif
    <li><small>Status: </small>
        @if(auth()->user()->status == 1)
        <span class="badge badge-success">Ativo</span>
        @else
        <span class="badge badge-danger">Inativo</span>
        @endif
    </li>
</ul>

<h4 class="mb-0 mt-5 titulo-card-body"><i class="fas fa-user fa-fw"></i> Foto do Perfil</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Altere sua foto do perfil</p>

<div class="ml-5 d-flex justify-content-start align-items-center">
    <div class="mr-4">
        <img class="rounded-circle" src="{{ asset('images/user-perfil.png') }}" alt="" width="130" height="130">
    </div>
    <div>
        <a class="btn btn-danger btn-sm mb-1" href="#"><i class="fa fa-file-image fa-fw"></i> Alterar Foto do Perfil</a>
        <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
    </div>
</div>
@endsection
