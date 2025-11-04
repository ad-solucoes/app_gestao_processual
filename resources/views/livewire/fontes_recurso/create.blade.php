<div>
	<button class="btn btn-link btn-btn" type="button" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Fonte de Recurso"><i class="fas fa-plus fa-fw"></i> Opção</button> 

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModalCreateFonteRecurso" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-plus fa-fw"></i> Adicionar Fonte de Recurso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
               <div class="modal-body">
                    <div class="form-group">
                        <label for="fonte_recurso_nome">Nome da Fonte de Recurso</label>
                        <input type="text" class="form-control" id="fonte_recurso_nome" wire:model="fonte_recurso_nome">
                        @error('fonte_recurso_nome') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    @if(auth()->user()->admin)
                    <div class="form-group">
                        <label for="fonte_recurso_orgao_id">Orgão</label>
                        <select wire:model="fonte_recurso_orgao_id" class="form-control custom-select" id="fonte_recurso_orgao_id">
                            <option value="">Selecione...</option>
                            @foreach($orgaos as $orgao)
                            <option @if(old('fonte_recurso_orgao_id') == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                            @endforeach
                        </select>
                        @error('fonte_recurso_orgao_id') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <div class="d-flex justify-content-center align-items-center" style="gap:3px">
                        <button type="button" wire:click.prevent="cancel()" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Fechar</button>
                        <span>|</span>
                        <button type="button" wire:click.prevent="store()" class="btn btn-primary close-modal"><i wire:loading.remove wire:target="store" class="fa fa-check fa-fw"></i><i wire:loading wire:target="store" class="fa fa-spinner fa-spin fa-fw"></i> Adicionar Registro</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
