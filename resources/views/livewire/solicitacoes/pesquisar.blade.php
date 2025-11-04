<div class="input-group-append">
    <button type="button" class="btn btn-link" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Solicitação"><i class="fa fa-search fa-fw" style="margin-left: -15px;"></i> Pesquisar (F9)</button>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" data-backdrop="static" id="exampleModalPesquisarSolicitacao" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-search fa-fw"></i> Pesquisar Solicitação</h5>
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
                            <label class="label-filtro" for="numero">Número da Solicitação:</label>
                            <input type="text" class="form-control" id="numero" wire:model.defer="numero" size="8" wire:keydown.enter="resultado()">
                        </div>

                        <div class="form-group mb-2 mr-3">
                            <label class="label-filtro" for="data">Data da Solicitação:</label>
                            <input type="text" class="form-control campoData" id="data" wire:model.defer="data" size="10" wire:keydown.enter="resultado()">
                        </div>

                        <div class="form-group mb-2 mr-3" wire:ignore>
                            <label class="label-filtro" for="orgao_id">Órgão:</label>
                            <select wire:model.defer="orgao" class="form-control custom-select" id="orgao_id" wire:keydown.enter="resultado()" style="padding-right: 40px">
                                <option value="">Selecione...</option>
                                @foreach($orgaos as $orgao)
                                <option value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2 mr-3" wire:ignore>
                            <label class="label-filtro" for="tipo">Tipo:</label>
                            <select wire:model.defer="tipo" class="form-control custom-select" id="tipo" wire:keydown.enter="resultado()" style="padding-right: 40px">
                                <option value="">Selecione...</option>
                                <option value="1">Aquisição</option>
                                <option value="2">Contratação</option>
                                <option value="3">Convênio</option>
                            </select>
                        </div>

                        <div class="form-group mb-2 mr-3" wire:ignore>
                            <label class="label-filtro" for="licitado">Licitado:</label>
                            <select wire:model.defer="licitado" class="form-control custom-select" id="licitado" wire:keydown.enter="resultado()" style="padding-right: 40px">
                                <option value="">Selecione...</option>
                                <option value="1">Sim</option>
                                <option value="2">Não</option>
                            </select>
                        </div>

                        <hr class="my-2" style="width: 100%;display: block;">

                        <div class="row" style="width: 100%; align-items: center;">
                            <div class="col-md-4">
                                <h5 class="m-0 p-0 text-muted">{{ count($solicitacoes) }} registros encontrados...</h5>
                            </div>
                            <div class="col-md-8 text-right">
                                <div style="width: 100%; display: flex;justify-content: flex-end;gap:15px">
                                    <div style="margin-right: -30px;">
                                        <button class="btn btn-primary btn-principal" type="button" wire:click.prevent="resultado()"><i wire:loading.remove wire:target="resultado" class="fa fa-search fa-fw"></i><i wire:loading wire:target="resultado" class="fa fa-spinner fa-spin fa-fw"></i> Procurar Solicitação (Enter)</button><span class="px-1">|</span><button class="btn btn-secondary btn-principal" type="button" wire:click.prevent="limpar()" data-toggle="tooltip" data-placement="top" title="Limpar Pesquisa"><i class="fa fa-broom"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-2" style="width: 100%;display: block;">

                    <table class="table table-bordered table-hover table-sm mt-4">
                        <thead class="thead-dark">
                            <tr>
                                <th width="50" class="text-center" wire:click="sortBy('solicitacao_id')" style="cursor: pointer;">
                                    #
                                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_id'])
                                </th>
                                <th width="100" class="text-center" wire:click="sortBy('solicitacao_nome')" style="cursor: pointer;">
                                    Data
                                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_nome'])
                                </th>
                                <th width="120" class="text-center" wire:click="sortBy('processo_nome')" style="cursor: pointer;">
                                    Solicitação nº
                                    @include('livewire.partials._sort-icon', ['field' => 'processo_nome'])
                                </th>
                                <th class="text-left" wire:click="sortBy('processo_nome')" style="cursor: pointer;">
                                    Fornecedor
                                    @include('livewire.partials._sort-icon', ['field' => 'processo_nome'])
                                </th>
                                <th width="90" class="text-center" wire:click="sortBy('processo_nome')" style="cursor: pointer;">
                                    Tipo
                                    @include('livewire.partials._sort-icon', ['field' => 'processo_nome'])
                                </th>
                                <th width="90" class="text-center" wire:click="sortBy('processo_nome')" style="cursor: pointer;">
                                    Licitado
                                    @include('livewire.partials._sort-icon', ['field' => 'processo_nome'])
                                </th>
                                <th width="80" class="text-center">Status</th>
                                <th class="text-center" width="180">Ações</th>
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
                            @forelse($solicitacoes as $solicitacao)
                            <tr wire:loading.remove wire:target="resultado">
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ formatoData($solicitacao->solicitacao_data) }}</td>
                                <td class="text-center">{{ $solicitacao->solicitacao_numero }}</td>
                                @if($solicitacao->solicitacao_fornecedor_id != null)
                                <td class="text-left">{{ $solicitacao->fornecedor->fornecedor_nome }} [{{ $solicitacao->fornecedor->fornecedor_documento }}]</td>
                                @else
                                <td>-</td>
                                @endif
                                <td class="text-center">
                                    @if($solicitacao->solicitacao_tipo == '1')
                                        Aquisição
                                    @elseif($solicitacao->solicitacao_tipo == '2')
                                        Contratação
                                    @elseif($solicitacao->solicitacao_tipo == '3')
                                        Convênio
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($solicitacao->solicitacao_licitado == 1)
                                        <span class="badge badge-success">SIM</span>
                                    @else
                                        <span class="badge badge-danger">NÃO</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($solicitacao->solicitacao_status == '1')
                                        <span class="badge badge-danger">{{ $solicitacao->status() }}</span>
                                    @elseif($solicitacao->solicitacao_status == '2')
                                        <span class="badge badge-warning">{{ $solicitacao->status() }}</span>
                                    @elseif($solicitacao->solicitacao_status == '3')
                                        <span class="badge badge-primary">{{ $solicitacao->status() }}</span>
                                    @elseif($solicitacao->solicitacao_status == '4')
                                        <span class="badge badge-secondary">{{ $solicitacao->status() }}</span>
                                    @elseif($solicitacao->solicitacao_status == '5')
                                        <span class="badge badge-success">{{ $solicitacao->status() }}</span>
                                    @endif
                                </td>
                                <td class="text-center">                                   
                                    <div class="btn-group">
                                        @if($solicitacao->matricula_atual)
                                        <button type="button" class="btn btn-success btn-sm disabled" title="Exibir" disabled><i class="fa fa-check fa-fw"></i> Selecione solicitacao</button>
                                        @else
                                        <button type="button" class="btn btn-success btn-sm" wire:click.prevent="selecionar({{$solicitacao->solicitacao_id}})" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-check fa-fw"></i> Selecione Solicitação</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr wire:loading.remove wire:target="resultado">
                                <td colspan="8" class="text-center">
                                    <h5 class="py-3 text-muted">
                                        <p class="fa fa-exclamation-circle fa-2x d-block"></p>
                                        <span>Nenhum solicitação encontrado...</span>
                                    </h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="row">
                        <div class="col-md-4">
                            Mostrando de {{ $solicitacoes->firstItem() ?? 0 }} ate {{ $solicitacoes->lastItem() ?? 0 }} de {{ $solicitacoes->total() }} registros
                        </div>
                        <div class="col-md-8">
                            {{ $solicitacoes->links() }}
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

@push('scripts')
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
@endpush



