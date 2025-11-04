<div>
    <div class="mt-3 area-filtro">
        <form class="form-inline" autocomplete="off">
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
                <label class="label-filtro" for="numero">Número Solicitação:</label>
                <input type="text" class="form-control" id="numero" wire:model.defer="numero" size="8" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="data">Data Solicitação:</label>
                <input type="text" class="form-control campoData" id="data" wire:model.defer="data" size="10" wire:keydown.enter="resultado()">
            </div>

            @if(auth()->user()->admin)
            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="orgao_id">Órgão:</label>
                <select wire:model.defer="orgao_id" class="form-control custom-select" id="orgao_id" wire:keydown.enter="resultado()" style="padding-right: 40px;">
                    <option value="">Selecione...</option>
                    @foreach($orgaos as $orgao)
                    <option value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="tipo">Tipo:</label>
                <select wire:model.defer="tipo" class="form-control custom-select" id="tipo" wire:keydown.enter="resultado()" style="padding-right: 40px;">
                    <option value="">Selecione...</option>
                    <option value="1">Aquisição</option>
                    <option value="2">Contratação</option>
                    <option value="3">Convênio</option>
                </select>
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="licitado">Licitado:</label>
                <select wire:model.defer="licitado" class="form-control custom-select" id="licitado" wire:keydown.enter="resultado()" style="padding-right: 40px;">
                    <option value="">Selecione...</option>
                    <option value="1">Sim</option>
                    <option value="2">Não</option>
                </select>
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="fornecedor">Fornecedor:</label>
                <input type="text" class="form-control" id="fornecedor" wire:model.defer="fornecedor" size="30" wire:keydown.enter="resultado()">
            </div>

            <hr class="my-2" style="width: 100%;display: block;">

            <div class="text-center mb-3 mt-2" style="width: 100%; display: flex; justify-content: center;align-items: center">
                <div class="btn-group mr-1">
                    <button type="button" class="btn @if($status != '') btn-secondary @else btn-success @endif" wire:click="definir_status('')"><i class="fa fa-list-ol fa-fw"></i> Todos os Status</button>
                    <button type="button" class="btn @if($status != '1') btn-secondary @else btn-danger @endif" wire:click="definir_status('1')"><i class="fa fa-calendar-check fa-fw"></i> Pendente</button>
                    <button type="button" class="btn @if($status != '2') btn-secondary @else btn-warning @endif" wire:click="definir_status('2')"><i class="fa fa-calendar-minus fa-fw"></i> Andamento</button>
                    <button type="button" class="btn @if($status != '3') btn-secondary @else btn-primary @endif" wire:click="definir_status('3')"><i class="fa fa-calendar-times fa-fw"></i> Processado</button>
                    <button type="button" class="btn @if($status != '4') btn-secondary @else btn-success @endif" wire:click="definir_status('4')"><i class="fa fa-calendar-times fa-fw"></i> Encerrado</button>
                    <button type="button" class="btn @if($status != '5') btn-secondary @else btn-dark @endif" wire:click="definir_status('5')"><i class="fa fa-calendar-times fa-fw"></i> Cancelado</button>
                </div>
            </div>

            <div class="row" style="width: 100%; align-items: center;">
                <div class="col-md-4">
                    <h5 class="m-0 p-0 text-muted">
                        @if($search_teste)
                            {{ $solicitacoes->total() }} registros encontrados...
                        @else
                            {{ count($solicitacoes) }} registros encontrados...
                        @endif
                    </h5>
                </div>
                <div class="col-md-8 text-right">
                    <div style="width: 100%; display: flex;justify-content: flex-end;gap:15px">
                        <div style="margin-right: -30px;">
                            <button class="btn btn-primary btn-principal" type="button" wire:click.prevent="resultado()"><i wire:loading.remove wire:target="resultado" class="fa fa-search fa-fw"></i><i wire:loading wire:target="resultado" class="fa fa-spinner fa-spin fa-fw"></i> Procurar Solicitação (Enter)</button><span class="px-1">|</span><button class="btn btn-secondary btn-principal" type="button" wire:click.prevent="limpar()" data-toggle="tooltip" data-placement="top" title="Limpar Pesquisa"><i class="fa fa-broom fa-fw"></i> (Esc)</button>
                        </div>
                    </div>
                </div>
            </div>            
        </form>
    </div>

    <table class="table table-bordered table-hover table-sm mt-4">
        <thead class="thead-dark">
            <tr>
                <th width="50" class="text-center" wire:click="sortBy('solicitacao_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_id'])
                </th>
                <th width="90" class="text-center" wire:click="sortBy('solicitacao_data')" style="cursor: pointer;">
                    Data
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_data'])
                </th>
                <th width="100" class="text-center" wire:click="sortBy('solicitacao_numero')" style="cursor: pointer;">
                    Solicit. nº
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_numero'])
                </th>
                <th class="text-left" wire:click="sortBy('fornecedor_nome')" style="cursor: pointer;">
                    Fornecedor
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_nome'])
                </th>
                <th width="80" class="text-center" wire:click="sortBy('solicitacao_tipo')" style="cursor: pointer;">
                    Tipo
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_tipo'])
                </th>
                <th width="90" class="text-center" wire:click="sortBy('solicitacao_licitado')" style="cursor: pointer;">
                    Licitado
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_licitado'])
                </th>
                <th width="80" class="text-center">Status</th>
                <th class="text-center" width="140">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="resultado, definir_status" class="hidden">
                <td colspan="8" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($solicitacoes as $solicitacao)
            <tr wire:loading.remove wire:target="resultado, definir_status">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ formatoData($solicitacao->solicitacao_data) }}</td>
                <td class="text-center">{{ $solicitacao->solicitacao_numero }}</td>
                @if($solicitacao->solicitacao_fornecedor_id != null)
                <td class="text-left">{{ $solicitacao->fornecedor->fornecedor_nome }} [{{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $solicitacao->fornecedor->fornecedor_documento_cpf : $solicitacao->fornecedor->fornecedor_documento_cnpj }}]</td>
                @else
                <td>- [ Não informado ] -</td>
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
                    @if($solicitacao->solicitacao_tipo == '3')
                    -
                    @else
                        @if($solicitacao->solicitacao_licitado == 1)
                            <span class="badge badge-success">SIM</span>
                        @else
                            <span class="badge badge-danger">NÃO</span>
                        @endif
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
                        @can('Exibir Solicitacao')
                        <a class="btn btn-secondary btn-sm" href="{{ route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @else
                        <a class="btn btn-secondary btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Exibir" disabled><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Solicitacao')
                        @if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
                        <a class="btn btn-warning btn-sm" href="{{ route('solicitacoes.edit', ['solicitacao' => $solicitacao->solicitacao_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endif
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Deletar Solicitacao')
                        @if($solicitacao->solicitacao_status == '1' or $solicitacao->solicitacao_status == '2')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $solicitacao->solicitacao_id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endif
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $solicitacao->solicitacao_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('solicitacoes.destroy', ['solicitacao' => $solicitacao->solicitacao_id]) }}" method="post">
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
            <tr wire:loading.remove wire:target="resultado, definir_status">
                <td colspan="8" class="text-center">
                    <h5 class="py-3 text-muted">
                        <p class="fa fa-exclamation-circle fa-2x d-block"></p>
                        <span>Nenhum registro encontrado...</span>
                    </h5>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($search_teste)
    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ $solicitacoes->firstItem() ?? 0 }} ate {{ $solicitacoes->lastItem() ?? 0 }} de {{ $solicitacoes->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $solicitacoes->links() }}
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ count($solicitacoes) ?? '0' }} até {{ count($solicitacoes) }} de {{ count($solicitacoes) }} registros
        </div>
    </div>    
    @endif
</div>
