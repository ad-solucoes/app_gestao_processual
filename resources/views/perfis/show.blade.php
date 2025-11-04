@extends('layouts.app')

@section('title', 'Gerenciamentos - Perfis - Exibir')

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
        <a href="{{ route('perfis.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
    </div>
    <div class="col-6 text-right">
        [ Gerenciamentos - Perfis - Exibir ]
    </div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Perfil</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<ul class="lista-exibir ml-3">
	<li><small>#ID:</small> <span>{{ $perfil->id }}</span></li>
	<li><small>Perfil:</small> <span>{{ $perfil->name }}</span></li>
    <li>
        <small>Ações:</small> 
        <ul>
            @can('Editar Perfil')
            <li><a href="{{ route('perfis.edit', ['perfil' => $perfil->id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Perfil</a></li>
            @endcan
        </ul>
    </li>
</ul>

<h3>Usuários com este perfil</h3>
<ul class="mt-2 ul-listagem">
    @forelse($perfil->users as $user)
        <li>{{$user->name}}</li>
    @empty
        <li>- Nenhuma usuário vínculado ao perfil</li>
    @endforelse
</ul>

<h3>Relação de Permissões do Perfil</h3>
<ul class="mt-2 ul-listagem">
@forelse($perfil->permissions as $permissao)
    <li>{{$permissao->name}}</li>
@empty
    <li>- Nenhuma permissão vínculada ao perfil</li>
@endforelse
</ul>
@endsection

@push('scripts')
<script type="text/javascript">
    $(function(){
        
    });
</script>
@endpush