<div style="display:inline">
    @if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
    <button type="button" class="btn btn-primary btn-principal" wire:click="create" data-toggle="tooltip" data-placement="right" title="Vincular Itens da Licitação"><i class="fa fa-check fa-fw"></i> Vincular Itens da Licitação</button>
    @else
    <button type="button" class="btn btn-primary btn-principal disabled" data-toggle="tooltip" data-placement="right" title="Vincular Itens da Licitação" disabled><i class="fa fa-check fa-fw"></i> Vincular Itens da Licitação</button>
    @endif

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" data-backdrop="static" id="exampleModalVincularLicitacao" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-check fa-fw"></i> Vincular Itens da Licitação</h5>
                    <button type="button" class="close" data-dismiss="modal" wire:click.prevent="cancel()">
                        <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
                <div class="modal-body">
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
                                <th width="80" class="text-center" wire:click="sortBy('item_nome')" style="cursor: pointer;">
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
                                <th class="text-center" width="60">Marcar</th>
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
                            @forelse($itens as $item)
                            <tr wire:loading.remove wire:target="searchTerm">
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $item->li_item }}</td>
                                <td class="text-left">
                                    {{ $item->li_objeto }}
                                    @if($item->li_unidade != '')
                                    | Unidade: {{ $item->li_unidade }}
                                    @endif
                                    @if($item->li_marca != '')
                                    | Marca: {{ $item->li_marca }}
                                    @endif
                                    @if($item->li_modelo != '')
                                    | Modelo: {{ $item->li_modelo }}
                                    @endif
                                </td>
                                <td class="text-center"><input type="number" wire:model="qtde_item.{{ $item->li_id }}" class="form-control" min="1"></td>
                                <td class="text-right">{{ formatoValor($item->li_valor_unitario) }}</td>
                                <td class="text-right">{{ formatoValor($item->li_quantidade * $item->li_valor_unitario) }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" wire:model="itens_selecionados.{{ $item->li_id }}" class="custom-control-input" id="customCheck{{ $item->li_id }}" value="{{ $item->li_id }}">
                                            <label class="custom-control-label" for="customCheck{{ $item->li_id }}"></label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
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
                                <th class="text-right">{{ formatoValor($solicitacao->licitacao->valor_total_itens()) }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="row">
                        <div class="col-md-4 text-left">
                            Mostrando de {{ $itens->firstItem() ?? 0 }} ate {{ $itens->lastItem() ?? 0 }} de {{ $itens->total() }} registros
                        </div>
                        <div class="col-md-8">
                            {{ $itens->links() }}
                        </div>
                    </div>       
                </div>  
                <div class="modal-footer">
                    <div class="d-flex justify-content-center align-items-center">
                        <button type="button" class="btn btn-success btn-principal" wire:click.prevent="vincular" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-check fa-fw"></i> Vincular Itens Selecionados</button> &nbsp;&nbsp;|&nbsp;&nbsp; 
                        <button type="button" wire:click.prevent="cancel()" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Fechar (Esc)</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    document.addEventListener('livewire:load', function () {
        shortcut.add("Enter",function() {
            @this.vincular()
        });
        shortcut.add("Esc",function() {
            @this.cancel()
        });
    })
</script>

