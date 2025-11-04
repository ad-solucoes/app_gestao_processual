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
                <th width="50" class="text-center" wire:click="sortBy('subelemento_despesa_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'subelemento_despesa_id'])
                </th>
                <th width="130" class="text-center" wire:click="sortBy('subelemento_despesa_nome')" style="cursor: pointer;">
                    Código
                    @include('livewire.partials._sort-icon', ['field' => 'subelemento_despesa_nome'])
                </th>
                <th class="text-left" wire:click="sortBy('subelemento_despesa_nome')" style="cursor: pointer;">
                    Subelemento de Despesa
                    @include('livewire.partials._sort-icon', ['field' => 'subelemento_despesa_nome'])
                </th>
                <th width="80" class="text-center">Status</th>
                <th class="text-center" width="140">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" wire:target="searchTerm" class="hidden">
                <td colspan="5" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($subelementos_despesa as $subelemento_despesa)
            <tr wire:loading.remove wire:target="searchTerm">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $subelemento_despesa->subelemento_despesa_codigo }}</td>
                <td>{{ $subelemento_despesa->subelemento_despesa_nome }}</td>
                <td class="text-center">
                    @if($subelemento_despesa->subelemento_despesa_status == '1')
                        <span class="badge badge-success">Ativo</span>
                    @else
                        <span class="badge badge-danger">Inativo</span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="btn-group">
                        <a class="btn btn-secondary btn-sm" href="{{ route('subelementos_despesa.show', ['subelemento_despesa' => $subelemento_despesa->subelemento_despesa_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        <a class="btn btn-warning btn-sm" href="{{ route('subelementos_despesa.edit', ['subelemento_despesa' => $subelemento_despesa->subelemento_despesa_id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $subelemento_despesa->subelemento_despesa_id }}"><i class="fa fa-trash fa-fw"></i></button>
                    </div>
                </td>
            </tr>

            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $subelemento_despesa->subelemento_despesa_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('subelementos_despesa.destroy', ['subelemento_despesa' => $subelemento_despesa->subelemento_despesa_id]) }}" method="post">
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
                <td colspan="5" class="text-center">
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
            Mostrando de {{ $subelementos_despesa->firstItem() ?? 0 }} ate {{ $subelementos_despesa->lastItem() ?? 0 }} de {{ $subelementos_despesa->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $subelementos_despesa->links() }}
        </div>
    </div>
</div>
