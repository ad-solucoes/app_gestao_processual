@extends('layouts.app')

@section('title', 'Gerenciamentos - Usuários - Gerenciar')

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
        <a href="{{ route('usuarios.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
    </div>
    <div class="col-6 text-right">
        [ Gerenciamentos - Usuários - Gerenciar ]
    </div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Gerenciando Usuário</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<p>Perfis para: {{$usuario->name}} {{$usuario->last_name}}</p>

<form class="mt-5" action="{{route('usuarios.perfisSync', ['usuario' => $usuario->id])}}" method="post" class="mt-4" autocomplete="off">
    @csrf
    @method('PUT')

    @foreach($perfis as $perfil)
    <div class="custom-control">
        <input type="checkbox" id="{{$perfil->id}}" name="{{$perfil->id}}" {{($perfil->can == 1 ? 'checked' : '')}}>
        <label class="" for="{{$perfil->id}}">{{$perfil->name}}</label>
    </div>
    @endforeach

    <button type="submit">Sincronizar {{$usuario->name}} {{$usuario->last_name}}</button>
</form>
@endsection

@push('scripts')
<script type="text/javascript">
    $(function(){
        
    });
</script>
@endpush