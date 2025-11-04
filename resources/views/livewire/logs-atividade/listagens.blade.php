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
        <thead>
            <tr>
                <th width="50" class="text-center" wire:click="sortBy('log_id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'log_id'])
                </th>
                <th class="text-left" wire:click="sortBy('log_tipo')" style="cursor: pointer;">
                    Tipo
                    @include('livewire.partials._sort-icon', ['field' => 'log_tipo'])
                </th>
                <th class="text-left" wire:click="sortBy('log_data')" style="cursor: pointer;">
                    Data
                    @include('livewire.partials._sort-icon', ['field' => 'log_data'])
                </th>
                <th class="text-left" wire:click="sortBy('log_descricao')" style="cursor: pointer;">
                    Descrição
                    @include('livewire.partials._sort-icon', ['field' => 'log_descricao'])
                </th>
                <th class="text-center" width="70">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" class="hidden">
                <td colspan="7" class="text-center" style="padding: 25px;font-size: 16px;">
                    <div>
                        <div class="ml-2">@include('livewire.partials._spinner')</div>
                        <div>Carregando registros...</div>
                    </div>
                </td>
            </tr>
            @forelse($logs as $log)
            <tr wire:loading.remove>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                @if($log->log_tipo == '1')
                    Atividades
                @elseif($log->log_tipo == '2')
                    Erros
                @elseif($log->log_tipo == '3')
                    Acessos
                @endif
            </td>
            <td>{{ $log->log_data }}</td>
            <td>{{ $log->log_descricao }}</td>
                <td class="text-center">
                    <div class="btn-group">
                        @can('Exibir Acao')
                        <a class="btn btn-secondary btn-sm" href="{{ route('logs_atividade.show', ['log' => $log->log_id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @endcan
                    </div>
                </td>
            </tr>

            @can('Deletar Calendario Letivo')
            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $log->log_id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('logs_atividade.destroy', ['log' => $log->log_id]) }}" method="post">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-secondary btn-flat" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button>
                                <button type="submit" class="btn btn-success btn-flat"><i class="fa fa-check fa-fw"></i> Sim</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endcan
            @empty
            <tr>
                <td colspan="3" class="text-center">Nenhum registro encontrado...</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="row">
        <div class="col-md-4">
            Mostrando de {{ $logs->firstItem() ?? 0 }} ate {{ $logs->lastItem() ?? 0 }} de {{ $logs->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $logs->links() }}
        </div>
    </div>
</div>
