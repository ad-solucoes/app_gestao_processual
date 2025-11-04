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
                <th width="50" class="text-center" wire:click="sortBy('id')" style="cursor: pointer;">
                    #
                    @include('livewire.partials._sort-icon', ['field' => 'id'])
                </th>
                <th class="text-left" wire:click="sortBy('name')" style="cursor: pointer;">
                    Nome do Usuário
                    @include('livewire.partials._sort-icon', ['field' => 'name'])
                </th>
                <th class="text-left" wire:click="sortBy('email')" style="cursor: pointer;">
                    E-mail
                    @include('livewire.partials._sort-icon', ['field' => 'email'])
                </th>
                <th width="170" class="text-left" wire:click="sortBy('admin')" style="cursor: pointer;">
                    Perfil
                    @include('livewire.partials._sort-icon', ['field' => 'admin'])
                </th>
                <th width="100" class="text-center">Status</th>
                <th class="text-center" width="170">Ações</th>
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
            @forelse($usuarios as $usuario)
            <tr wire:loading.remove>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->email }}</td>
                <td class="text-left">
                    @if($usuario->admin == '1')
                        Administrador
                    @else
                        Unid. Requisitante
                    @endif
                </td>
                <td class="text-center">
                    @if($usuario->status == '1')
                        <span class="badge badge-success">Ativo</span>
                    @else
                        <span class="badge badge-danger">Inativo</span>
                    @endif
                </td>
                <td class="text-center">
                    <a class="btn btn-success btn-sm" href="{{ route('usuarios.perfis', ['usuario' => $usuario->id]) }}" data-toggle="tooltip" data-placement="top" title="Perfis"><i class="fa fa-cog"></i></a>
                    <div class="btn-group">
                        @can('Exibir Usuario')
                        <a class="btn btn-secondary btn-sm" href="{{ route('usuarios.show', ['usuario' => $usuario->id]) }}" data-toggle="tooltip" data-placement="top" title="Exibir"><i class="fa fa-eye"></i></a>
                        @endcan
                        @can('Editar Usuario')
                        <a class="btn btn-warning btn-sm" href="{{ route('usuarios.edit', ['usuario' => $usuario->id]) }}" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                        @endcan
                        @can('Deletar Usuario')
                        <button type="button" class="btn btn-danger btn-flat btn-sm" data-toggle="modal" data-target="#modalDelete{{ $usuario->id }}"><i class="fa fa-trash fa-fw"></i></button>
                        @endcan
                    </div>
                </td>
            </tr>

            @can('Deletar Usuario')
            <!-- Modal Delete -->
            <div class="modal fade" id="modalDelete{{ $usuario->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                            <form action="{{ route('usuarios.destroy', ['usuario' => $usuario->id]) }}" method="post">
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
            Mostrando de {{ $usuarios->firstItem() ?? 0 }} ate {{ $usuarios->lastItem() ?? 0 }} de {{ $usuarios->total() }} registros
        </div>
        <div class="col-md-8">
            {{ $usuarios->links() }}
        </div>
    </div>
</div>
