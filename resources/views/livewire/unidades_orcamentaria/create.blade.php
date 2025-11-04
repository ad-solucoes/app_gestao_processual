<div style="display:{{ $display ?? 'flex' }}">
	<button class="btn btn-link btn-btn" type="button" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Unidade Orçamentária"><i class="fas fa-plus fa-fw"></i> Opção</button> 

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModalCreateUnidadeOrcamentaria" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-plus fa-fw"></i> Adicionar Unidade Orçamentária</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
               <div class="modal-body">
                    <div class="form-group">
                        <label for="unidade_orcamentaria_codigo">Código</label>
                        <input type="text" wire:model="unidade_orcamentaria_codigo" class="form-control" id="unidade_orcamentaria_codigo" value="{{ old('unidade_orcamentaria_codigo') }}">
                        @error('unidade_orcamentaria_codigo') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="unidade_orcamentaria_nome">Nome do Unidade Orçamentária</label>
                        <input type="text" wire:model="unidade_orcamentaria_nome" class="form-control" id="unidade_orcamentaria_nome" value="{{ old('unidade_orcamentaria_nome') }}">
                        @error('unidade_orcamentaria_nome') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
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
