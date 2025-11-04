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
                <th width="50" class="text-center" wire:click="sortBy('fornecedor_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_id'])
                </th>
                <th class="text-left" wire:click="sortBy('fornecedor_nome')" style="cursor: pointer;">
                    Fornecedor
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_nome'])
                </th>
                <th width="140" class="text-center" wire:click="sortBy('fornecedor_tipo_pessoa')" style="cursor: pointer;">
                    Tipo de Pessoa
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_tipo_pessoa'])
                </th>
                <th width="180" class="text-center" wire:click="sortBy('fornecedor_documento')" style="cursor: pointer;">
                    Documento
                    @include('livewire.partials._sort-icon', ['field' => 'fornecedor_documento'])
                </th>
                <th width="80" class="text-center">Status</th>
                <th class="text-center" width="140">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="searchTerm" class="hidden">
                <td colspan="6" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($fornecedores as $fornecedor)
            <tr wire:loading.remove wire:target="searchTerm">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $fornecedor->fornecedor_nome }}</td>
                <td class="text-center">
                    @if($fornecedor->fornecedor_tipo_pessoa == 'fisica')
                        Física
                    @else
                        Jurídica
                    @endif
                </td>
                <td class="text-center">{{ $fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $fornecedor->fornecedor_documento_cpf : $fornecedor->fornecedor_documento_cnpj }}</td>
                <td class="text-center">
                    @if($fornecedor->fornecedor_status == '1')
                        <span class="badge badge-success">Ativo</span>
                    @else
                        <span class="badge badge-danger">Inativo</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        @can('Exibir Fornecedor')
                        <a class="btn btn-secondary btn-sm" href="{{ route('fornecedores.show', ['fornecedor' => $fornecedor->fornecedor_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @else
                        <a class="btn btn-secondary btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Exibir" disabled><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Fornecedor')
                        <a class="btn btn-warning btn-sm" href="{{ route('fornecedores.edit', ['fornecedor' => $fornecedor->fornecedor_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @else
                        <a class="btn btn-warning btn-sm disabled" href="#" data-toggle="tooltip" data-placement="top" title="Editar" disabled><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Deletar Fornecedor')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $fornecedor->fornecedor_id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @else
                        <button type="button" class="btn btn-danger btn-flat btn-sm disabled" disabled><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $fornecedor->fornecedor_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('fornecedores.destroy', ['fornecedor' => $fornecedor->fornecedor_id]) }}" method="post">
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
                <td colspan="6" class="text-center">
                    <h5 class="py-3 text-muted">
                        <p class="fa fa-exclamation-circle fa-2x d-block"></p>
                        <span>Nenhum registro encontrado...</span>
                    </h5>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ $fornecedores->firstItem() ?? 0 }} ate {{ $fornecedores->lastItem() ?? 0 }} de {{ $fornecedores->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $fornecedores->links() }}
        </div>
    </div>
</div>
