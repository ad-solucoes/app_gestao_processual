<div style="display:{{ $display ?? 'flex' }}">
	<button class="btn btn-link btn-btn" type="button" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Projeto/Atividade"><i class="fas fa-plus fa-fw"></i> Opção</button> 

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModalCreateProjetoAtividade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-plus fa-fw"></i> Adicionar Projeto/Atividade</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
               <div class="modal-body">
                    <div class="form-group">
                        <label for="projeto_atividade_codigo">Código</label>
                        <input type="text" wire:model="projeto_atividade_codigo" class="form-control" id="projeto_atividade_codigo" value="{{ old('projeto_atividade_codigo') }}">
                        @error('projeto_atividade_codigo') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="projeto_atividade_nome">Nome do Projeto/Atividade</label>
                        <input type="text" wire:model="projeto_atividade_nome" class="form-control" id="projeto_atividade_nome" value="{{ old('projeto_atividade_nome') }}">
                        @error('projeto_atividade_nome') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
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
