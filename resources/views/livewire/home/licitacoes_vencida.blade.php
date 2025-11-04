{{ $licitacoes->links('vendor.livewire.pagination-dashboard') }}

<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th width="110" class="text-center">Data</th>
            <th>Licitação</th>
            <th width="70" class="text-center">Dias</th>
            <th width="50" class="text-center"></th>
        </tr>
    </thead>
    <tbody wire:loading>
        <tr>
            <td colspan="4">
                <span class="ml-2">@include('livewire.partials._spinner')</span>
            </td>
        </tr>
    </tbody>
    <tbody wire:loading.remove>
        @if(count($licitacoes))
            @foreach($licitacoes as $licitacao)
            <tr>
                <td class="text-center">{{ formatoData($licitacao->licitacao_data_inicio) }}</td>
                <td class="text-left">{{ $licitacao->licitacao_numero }} - {{ $licitacao->fornecedor->fornecedor_nome }}</td>
                <td class="text-center">{{ diaAtrasado(date('Y-m-d'), $licitacao->licitacao_data_termino) }}</td>
                <td>
                    @can('Exibir Conta a Pagar')
                    <a href="{{ route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]) }}" class="btn btn-secondary btn-flat btn-sm"><i class="fa fa-eye fa-fw"></i></a>
                    @endcan
                </td>
            </tr>
            @endforeach
        @else
        <tr>
            <td colspan="4" class="text-center py-3">
                <i class="fa fa-exclamation-triangle fa-2x"></i>
                <h5>Nenhum registro encontrado...</h5>
            </td>
        </tr>
        @endif
    </tbody>
</table>
<div class="row align-items-center">
    <div class="col">
        Mostrando de {{ $licitacoes->firstItem() ?? 0 }} ate {{ $licitacoes->lastItem() ?? 0 }} de {{ $licitacoes->total() }} registros
    </div>
</div>