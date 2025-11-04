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
                <label class="label-filtro" for="numero">Número:</label>
                <input type="text" class="form-control" id="numero" wire:model.defer="numero" size="8" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="fornecedor">Fornecedor:</label>
                <input type="text" class="form-control" id="fornecedor" wire:model.defer="fornecedor" size="50" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="modalidade">Modalidade:</label>
                <select name="modalidade" wire:model.defer="modalidade" class="custom-select" id="modalidade" style="padding-right: 40px;">
                    <option value="">Selecione...</option>
                    @foreach($modalidades as $modalidade)
                    <option value="{{ $modalidade->modalidade_id }}">{{ $modalidade->modalidade_nome }}</option>
                    @endforeach            
                </select>
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="data_inicial">Data Inicial:</label>
                <input type="text" class="form-control campoData" id="data_inicial" wire:model.defer="data_inicial" size="8" wire:keydown.enter="resultado()">
            </div>

            <div class="form-group mb-2 mr-3">
                <label class="label-filtro" for="data_termino">Data Término:</label>
                <input type="text" class="form-control campoData" id="data_termino" wire:model.defer="data_termino" size="8" wire:keydown.enter="resultado()">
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
                            {{ $licitacoes->total() }} registros encontrados...
                        @else
                            {{ count($licitacoes) }} registros encontrados...
                        @endif
                    </h5>
                </div>
                <div class="col-md-8 text-right">
                    <div style="width: 100%; display: flex;justify-content: flex-end;gap:15px">
                        <div style="margin-right: -30px;">
                            <button class="btn btn-primary btn-principal" type="button" wire:click.prevent="resultado()"><i wire:loading.remove wire:target="resultado" class="fa fa-search fa-fw"></i><i wire:loading wire:target="resultado" class="fa fa-spinner fa-spin fa-fw"></i> Procurar Licitação (Enter)</button><span class="px-1">|</span><button class="btn btn-secondary btn-principal" type="button" wire:click.prevent="limpar()" data-toggle="tooltip" data-placement="top" title="Limpar Pesquisa"><i class="fa fa-broom fa-fw"></i> (Esc)</button>
                        </div>
                    </div>
                </div>
            </div>            
        </form>
    </div>

    <table class="table table-bordered table-hover table-sm mt-4">
        <thead class="thead-dark">
            <tr>
                <th width="50" class="text-center" wire:click="sortBy('licitacao_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'licitacao_id'])
                </th>
                <th width="100" class="text-center" wire:click="sortBy('licitacao_data_inicio')" style="cursor: pointer;">
                    Data Início
                    @include('livewire.partials._sort-icon', ['field' => 'licitacao_data_inicio'])
                </th>
                <th class="text-left" wire:click="sortBy('fornecedor_nome')" style="cursor: pointer;">
                    Fornecedor
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_nome'])
                </th>
                <th class="text-left" wire:click="sortBy('modalidade_nome')" style="cursor: pointer;">
                    Modalidade
                    @include('livewire.partials._sort-icon', ['field' => 'modalidade_nome'])
                </th>
                <th class="text-center" wire:click="sortBy('licitacao_numero')" style="cursor: pointer;">
                    Número
                    @include('livewire.partials._sort-icon', ['field' => 'licitacao_numero'])
                </th>
                <th width="80" class="text-center">Status</th>
                <th class="text-center" width="140">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="resultado" class="hidden">
                <td colspan="7" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($licitacoes as $licitacao)
            <tr wire:loading.remove wire:target="resultado">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ formatoData($licitacao->licitacao_data_inicio) }}</td>
                <td>{{ $licitacao->fornecedor->fornecedor_nome }}</td>
                <td>{{ $licitacao->modalidade->modalidade_nome }}</td>
                <td class="text-center">{{ $licitacao->licitacao_numero }}</td>
                <td class="text-center">
                    @if($licitacao->licitacao_status == '1')
                        <span class="badge badge-success">Ativo</span>
                    @else
                        <span class="badge badge-danger">Inativo</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        @can('Exibir Licitacao')
                        <a class="btn btn-secondary btn-sm" href="{{ route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @else
                        <a class="btn btn-secondary btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Exibir" disabled><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Licitacao')
                        <a class="btn btn-warning btn-sm" href="{{ route('licitacoes.edit', ['licitacao' => $licitacao->licitacao_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Deletar Licitacao')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $licitacao->licitacao_id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $licitacao->licitacao_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('licitacoes.destroy', ['licitacao' => $licitacao->licitacao_id]) }}" method="post">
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
            <tr wire:loading.remove wire:target="resultado">
                <td colspan="7" class="text-center">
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
            Mostrando de {{ $licitacoes->firstItem() ?? 0 }} ate {{ $licitacoes->lastItem() ?? 0 }} de {{ $licitacoes->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $licitacoes->links() }}
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ count($licitacoes) ?? '0' }} até {{ count($licitacoes) }} de {{ count($licitacoes) }} registros
        </div>
    </div>    
    @endif
</div>

@push('scripts')
<script type="text/javascript">
    document.addEventListener('livewire:load', function () {
        shortcut.add("Enter",function() {
            @this.resultado()
        });
        shortcut.add("Esc",function() {
            @this.limpar()
        });
    });
</script>
@endpush
