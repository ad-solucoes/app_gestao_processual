@extends('layouts.app')

@section('title', 'Gerenciamentos - Perfis - Gerenciar')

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
        [ Gerenciamentos - Perfis - Gerenciar ]
    </div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Gerenciando Perfil</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<p>Permissões para: {{$perfil->name}}</p>

<form class="mt-5" action="{{route('perfis.permissoesSync', ['perfil' => $perfil->id])}}" method="post" class="mt-4" autocomplete="off">

        <div class="row" style="margin-bottom: 25px">
            <div class="col-md-9 col-md-offset-3">
                @csrf
                @method('PUT')

                @foreach($permissoes as $permissao)
                    <div class="custom-control">
                        <input type="checkbox" class="" id="{{$permissao->id}}" name="{{$permissao->id}}" {{($permissao->can == 1 ? 'checked' : '')}}>
                        <label class="" for="{{$permissao->id}}">{{$permissao->name}}</label>
                    </div>
                @endforeach
            </div>
        </div>
        
        <button type="submit">Sincronizar {{$perfil->name}}</button>
    </div>
</form>
@endsection

@push('scripts')
<script type="text/javascript">
    $(function(){
        
    });
</script>
@endpush