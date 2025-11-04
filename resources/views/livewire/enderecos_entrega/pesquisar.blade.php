<div class="input-group-append">
    <button type="button" class="btn btn-link btn-btn" wire:click="create" data-toggle="tooltip" data-placement="right" title="Pesquisar Endereço de Entrega"><i class="fa fa-search fa-fw"></i> Pesquisar</button>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" data-backdrop="static" id="exampleModalPesquisarEnderecoEntrega" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-search fa-fw"></i> Pesquisar Endereço de Entrega</h5>
                    <button type="button" class="close" data-dismiss="modal" wire:click.prevent="cancel()">
                        <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-inline" autocomplete="off">
                        <div class="form-group mb-2 mr-3">
                            <select wire:model="perPage" class="custom-select">
                                <option>2</option>
                                <option>5</option>
                                <option>10</option>
                                <option>15</option>
                                <option>25</option>
                            </select>
                        </div>

                        <div class="form-group mb-2 mr-3">
                            <label class="label-filtro" for="nome">Nome do Endereço de Entrega:</label>
                            <input type="text" class="form-control" id="nome" wire:model.defer="nome" size="50" wire:keydown.enter="resultado()">
                        </div>

                        <hr class="my-2" style="width: 100%;display: block;">

                        <div class="row" style="width: 100%; align-items: center;">
                            <div class="col-md-4">
                                <h5 class="m-0 p-0 text-muted">{{ count($enderecos_entrega) }} registros encontrados...</h5>
                            </div>
                            <div class="col-md-8 text-right">
                                <div style="width: 100%; display: flex;justify-content: flex-end;gap:15px">
                                    <div class="form-group form-check mr-3">
                                        <input type="checkbox" wire:model.defer="listar_todos" class="form-check-input" id="exampleCheck1" wire:keydown.enter="resultado()">
                                        <label for="exampleCheck1">Listar todos os registros</label>
                                    </div>

                                    <div style="margin-right: -30px;">
                                        <button class="btn btn-primary" type="button" wire:click.prevent="resultado()"><i wire:loading.remove wire:target="resultado" class="fa fa-search fa-fw"></i><i wire:loading wire:target="resultado" class="fa fa-spinner fa-spin fa-fw"></i> Procurar Endereço de Entrega (Enter)</button><span class="px-1">|</span><button class="btn btn-secondary" type="button" wire:click.prevent="limpar()" data-toggle="tooltip" data-placement="top" title="Limpar Pesquisa"><i class="fa fa-broom"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-2" style="width: 100%;display: block;">

                    <table class="table table-bordered table-hover table-sm mt-4">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50" class="text-center" wire:click="sortBy('endereco_entrega_id')" style="cursor: pointer;">
                                    #
                                    @include('livewire.partials._sort-icon', ['field' => 'endereco_entrega_id'])
                                </th>
                                <th class="text-center" wire:click="sortBy('endereco_entrega_nome')" style="cursor: pointer;">
                                    Endereço de Entrega
                                    @include('livewire.partials._sort-icon', ['field' => 'endereco_entrega_nome'])
                                </th>
                                <th width="80" class="text-center">Status</th>
                                <th class="text-center" width="160">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="resultado" class="hidden">
                                <td colspan="8" class="text-center" style="padding: 25px;font-size: 16px;">
                                    <div>
                                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                                        <div>Carregando registros...</div>
                                    </div>
                                </td>
                            </tr>
                            @forelse($enderecos_entrega as $endereco_entrega)
                            <tr wire:loading.remove wire:target="resultado">
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-left">
                                    {{ $endereco_entrega->endereco_entrega_nome }}
                                    @if($endereco_entrega->endereco_entrega_padrao)
                                    <span class="badge badge-secondary">Padrão</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($endereco_entrega->endereco_entrega_status == '1')
                                    <span class="badge badge-success">Ativo</span>
                                    @else
                                    <span class="badge badge-danger">Inativo</span>
                                    @endif
                                </td>
                                <td class="text-center">                                   
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-success btn-sm" wire:click.prevent="selecionar({{$endereco_entrega->endereco_entrega_id}})" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-check fa-fw"></i> Selecione Endereço</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr wire:loading.remove wire:target="resultado">
                                <td colspan="8" class="text-center">
                                    <h5 class="py-3 text-muted">
                                        <p class="fa fa-exclamation-circle fa-2x d-block"></p>
                                        <span>Nenhum endereço de entrega encontrado...</span>
                                    </h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="row">
                        <div class="col-md-4">
                            Mostrando de {{ $enderecos_entrega->firstItem() ?? 0 }} ate {{ $enderecos_entrega->lastItem() ?? 0 }} de {{ $enderecos_entrega->total() }} registros
                        </div>
                        <div class="col-md-8">
                            {{ $enderecos_entrega->links() }}
                        </div>
                    </div>
                </div>  
                <div class="modal-footer">
                    <div class="d-flex justify-content-center align-items-center">
                        <button type="button" wire:click.prevent="cancel()" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Fechar (Esc)</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    document.addEventListener('livewire:load', function () {
        shortcut.add("Enter",function() {
            @this.resultado()
        });
        shortcut.add("Esc",function() {
            @this.cancel()
        });
    })
</script>

