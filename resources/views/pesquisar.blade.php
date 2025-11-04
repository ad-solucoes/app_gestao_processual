@extends('layouts.app')

@section('title', 'Pesquisar')

@push('styles')
    <style>
        
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
    <div class="col-6">
        
    </div>
    <div class="col-6 text-right">
        [ Pesquisar ]
    </div>
</div>

@if($tipo == 'solicitacao')
    <h4 class="mb-0 titulo-card-body"><i class="fas fa-user fa-fw"></i> Informações da Solicitação</h4>
    <p class="mt-0 text-muted subtitulo-card-body">- Informações da solicitação pesquisada...</p>

    @if($solicitacao)
    <ul class="lista-exibir ml-5">
        <li><small>Número da Solicitação:</small> <b>{{ $solicitacao->solicitacao_numero }}</b></li>
    </ul>
    @else
    <h5>Não existe nenhuma solicitação com este número pesquisado!</h5>
    @endif
@else
    <h4 class="mb-0 titulo-card-body"><i class="fas fa-user fa-fw"></i> Informações do Processo</h4>
    <p class="mt-0 text-muted subtitulo-card-body">- Informações do processo pesquisado...</p>

    @if($processo)
    <ul class="lista-exibir ml-5">
        <li><small>Número do Processo:</small> <b>{{ $processo->processo_numero }}</b></li>
    </ul>
    @else
    <h5>Não existe nenhum processo com este número pesquisado!</h5>
    @endif
@endif
@endsection

@push('scripts')
    <script type="text/javascript">
        $(function(){
            //
        });
    </script>
@endpush
