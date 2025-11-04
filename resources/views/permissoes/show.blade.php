@extends('layouts.app')

@section('title', 'Gerenciamentos - Permissões')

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
		<a href="{{ route('permissoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Gerenciamentos - Permissões - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Permissão</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<ul class="lista-exibir ml-3">
	<li><small>#ID:</small> <span>{{ $permissao->id }}</span></li>
	<li><small>Permissão:</small> <span>{{ $permissao->name }}</span></li>
	<li>
        <small>Ações:</small> 
        <ul>
            @can('Editar Permissao')
            <li><a href="{{ route('permissoes.edit', ['permissao' => $permissao->id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Permissão</a></li>
            @endcan
        </ul>
    </li>
</ul>
@endsection

@push('scripts')
<script type="text/javascript">
	$(function(){
		
	});
</script>
@endpush