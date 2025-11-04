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
                <th class="text-left" wire:click="sortBy('log_descricao')" style="cursor: pointer;">
                    IP nº
                    @include('livewire.partials._sort-icon', ['field' => 'log_descricao'])
                </th>
            </tr>
        </thead>
        <tbody>
            <tr wire:loading.class="table-row" wire:loading.remove.class="hidden" class="hidden">
                <td colspan="5" class="text-center" style="padding: 25px;font-size: 16px;">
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
                <td>{{ $log->log_ip_origem }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Nenhum registro encontrado...</td>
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
