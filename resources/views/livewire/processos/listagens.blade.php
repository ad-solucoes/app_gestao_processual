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
                <label class="label-filtro" for="numero">Número Processo:</label>
                <input type="text" class="form-control" id="numero" wire:model.defer="numero" size="8" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="data">Data Processo:</label>
                <input type="text" class="form-control campoData" id="data" wire:model.defer="data" size="10" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="orgao">Órgão:</label>
                <select wire:model.defer="orgao" class="form-control custom-select" id="orgao" wire:keydown.enter="resultado()" style="padding-right: 40px;">
                    @if(auth()->user()->admin)
                    <option value="">Selecione...</option>
                    @foreach($orgaos as $orgao)
                    <option value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                    @endforeach
                    @else
                    <option selected value="{{ auth()->user()->orgao->orgao_id }}">{{ auth()->user()->orgao->orgao_nome }}</option>
                    @endif
                </select>
            </div>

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
                <label class="label-filtro" for="numero_solicitacao">Número da Solicitação:</label>
                <input type="text" class="form-control" id="numero_solicitacao" wire:model.defer="numero_solicitacao" size="12" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="status">Status:</label>
                <select name="status" wire:model.defer="status" class="custom-select" id="status" style="padding-right: 40px;">
                    <option value="">Selecione...</option>       
                    <option value="1">Ativo</option>       
                    <option value="2">Inativo</option>       
                </select>
            </div>

            <hr class="my-2" style="width: 100%;display: block;">

            <div class="row" style="width: 100%; align-items: center;">
                <div class="col-md-4">
                    <h5 class="m-0 p-0 text-muted">
                        @if($search_teste)
                            {{ $processos->total() }} registros encontrados...
                        @else
                            {{ count($processos) }} registros encontrados...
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
                <th width="50" class="text-center" wire:click="sortBy('processo_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'processo_id'])
                </th>
                <th width="100" class="text-center" wire:click="sortBy('processo_data')" style="cursor: pointer;">
                    Data
                    @include('livewire.partials._sort-icon', ['field' => 'processo_data'])
                </th>
                <th width="120" class="text-center" wire:click="sortBy('processo_numero')" style="cursor: pointer;">
                    Processo nº
                    @include('livewire.partials._sort-icon', ['field' => 'processo_numero'])
                </th>
                <th width="120" class="text-center" wire:click="sortBy('solicitacao_numero')" style="cursor: pointer;">
                    Solicitação nº
                    @include('livewire.partials._sort-icon', ['field' => 'solicitacao_numero'])
                </th>
                <th class="text-left" wire:click="sortBy('orgao_nome')" style="cursor: pointer;">
                    Unidade Requisitante
                    @include('livewire.partials._sort-icon', ['field' => 'orgao_nome'])
                </th>
                <th width="90" class="text-center" wire:click="sortBy('solicitacao_tipo')" style="cursor: pointer;">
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
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="searchTerm" class="hidden">
                <td colspan="9" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($processos as $processo)
            <tr wire:loading.remove wire:target="searchTerm">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ formatoData($processo->processo_data) }}</td>
                <td class="text-center">{{ $processo->processo_numero }}</td>
                <td class="text-center">{{ $processo->solicitacao->solicitacao_numero }}</td>
                <td class="text-left">{{ $processo->solicitacao->orgao->orgao_nome }}</td>
                <td class="text-center">
                    @if($processo->solicitacao->solicitacao_tipo == '1')
                        Aquisição
                    @elseif($processo->solicitacao->solicitacao_tipo == '2')
                        Contratação
                    @elseif($processo->solicitacao->solicitacao_tipo == '3')
                        Convênio
                    @endif
                </td>
                <td class="text-center">
                    @if($processo->solicitacao->solicitacao_licitado == 1)
                        <span class="badge badge-success">SIM</span>
                    @else
                        <span class="badge badge-danger">NÃO</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($processo->processo_status == '1')
                        <span class="badge badge-warning">{{ $processo->status() }}</span>
                    @elseif($processo->processo_status == '2')
                        <span class="badge badge-success">{{ $processo->status() }}</span>
                    @elseif($processo->processo_status == '3')
                        <span class="badge badge-danger">{{ $processo->status() }}</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        @can('Exibir Processo')
                        <a class="btn btn-secondary btn-sm" href="{{ route('processos.show', ['processo' => $processo->processo_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @else
                        <a class="btn btn-secondary btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Exibir" disabled><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Processo')
                        <a class="btn btn-warning btn-sm" href="{{ route('processos.edit', ['processo' => $processo->processo_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Deletar Processo')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $processo->processo_id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $processo->processo_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('processos.destroy', ['processo' => $processo->processo_id]) }}" method="post">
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
                <td colspan="9" class="text-center">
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
            Mostrando de {{ $processos->firstItem() ?? 0 }} ate {{ $processos->lastItem() ?? 0 }} de {{ $processos->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $processos->links() }}
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ count($processos) ?? '0' }} até {{ count($processos) }} de {{ count($processos) }} registros
        </div>
    </div>    
    @endif
</div>
