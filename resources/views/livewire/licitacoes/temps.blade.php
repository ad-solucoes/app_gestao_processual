<div>
    <div class="row">
        <div class="col form-inline">
            <select wire:model="perPage" class="custom-select">
                <option>2</option>
                <option>5</option>
                <option>10</option>
                <option>15</option>
                <option>25</option>
            </select>
        </div>
        <div class="col">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fa fa-search"></i></span>
                </div>
                <input type="text" class="form-control search-input" wire:model.debounce.500ms="searchTerm" placeholder="Procurar por..." wire:keydown.debounce.500ms="atualizando">
            </div>
        </div>
    </div>

    <table class="table table-bordered table-hover table-sm mt-4">
        <thead class="thead-dark">
            <tr>
                <th width="40" class="text-center" wire:click="sortBy('li_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'li_id'])
                </th>
                <th width="100" class="text-center" wire:click="sortBy('item_nome')" style="cursor: pointer;">
                    Item
                    @include('livewire.partials._sort-icon', ['field' => 'item_nome'])
                </th>
                <th class="text-left" wire:click="sortBy('item_nome')" style="cursor: pointer;">
                    Descrição do Objeto
                    @include('livewire.partials._sort-icon', ['field' => 'item_nome'])
                </th>
                <th width="80" class="text-center" wire:click="sortBy('item_nome')" style="cursor: pointer;">
                    QTDE
                    @include('livewire.partials._sort-icon', ['field' => 'item_nome'])
                </th>
                <th width="100" class="text-right" wire:click="sortBy('item_nome')" style="cursor: pointer;">
                    Vlr Unit.
                    @include('livewire.partials._sort-icon', ['field' => 'item_nome'])
                </th>
                <th width="100" class="text-right" wire:click="sortBy('item_nome')" style="cursor: pointer;">
                    Total
                    @include('livewire.partials._sort-icon', ['field' => 'item_nome'])
                </th>
                <th class="text-center" width="120">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="searchTerm" class="hidden">
                <td colspan="8" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($itens as $temp)
            <tr wire:loading.remove wire:target="searchTerm">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $temp->li_item }}</td>
                <td class="text-left">
                    {{ $temp->li_objeto }}
                    @if($temp->li_unidade != '')
                    | Unidade: {{ $temp->li_unidade }}
                    @endif
                    @if($temp->li_marca != '')
                    | Marca: {{ $temp->li_marca }}
                    @endif
                    @if($temp->li_modelo != '')
                    | Modelo: {{ $temp->li_modelo }}
                    @endif
                </td>
                <td class="text-center">{{ $temp->li_quantidade }}</td>
                <td class="text-right">{{ formatoValor($temp->li_valor_unitario) }}</td>
                <td class="text-right">{{ formatoValor($temp->li_quantidade * $temp->li_valor_unitario) }}</td>
                <td class="text-center">
                    <div class="btn-group">
                        @can('Exibir Item de Licitacao')
                        <a class="btn btn-secondary btn-sm" href="{{ route('licitacoes.temps.show', ['licitacao' => $licitacao->licitacao_id, 'temp' => $temp->li_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @else
                        <a class="btn btn-secondary btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Exibir" disabled><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Item de Licitacao')
                        <a class="btn btn-warning btn-sm" href="{{ route('licitacoes.temps.edit', ['licitacao' => $licitacao->licitacao_id, 'temp' => $temp->li_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Editar Item de Licitacao')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $temp->li_id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $temp->li_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-trash fa-fw"></i> Deletar Registro</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="px-2 py-3">
                                <i class="fa fa-exclamation-triangle fa-2x"></i>
                                <h5>Você deseja continuar?</h5>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <form action="{{ route('licitacoes.temps.destroy', ['licitacao' => $licitacao->licitacao_id, 'temp' => $temp->li_id]) }}" method="post">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button>
                                <button type="submit" class="btn btn-success btn-flat"><i class="fa fa-check fa-fw"></i> Sim</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <tr wire:loading.remove wire:target="searchTerm">
                <td colspan="8" class="text-center">
                    <h5 class="py-3 text-muted">
                        <p class="fa fa-exclamation-circle fa-2x d-block"></p>
                        <span>Nenhum registro encontrado...</span>
                    </h5>
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Valor Total R$</th>
                <th class="text-right">{{ formatoValor($licitacao->valor_total_temps()) }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ $itens->firstItem() ?? 0 }} ate {{ $itens->lastItem() ?? 0 }} de {{ $itens->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $itens->links() }}
        </div>
    </div>
</div>
