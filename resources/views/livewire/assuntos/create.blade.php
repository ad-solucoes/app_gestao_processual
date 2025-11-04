<div>
	<button class="btn btn-link btn-btn" type="button" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Assunto"><i class="fas fa-plus fa-fw"></i> Opção</button> 

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModalCreateAssunto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-plus fa-fw"></i> Adicionar Assunto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
               <div class="modal-body">
                    <div class="form-group">
                        <label for="assunto_agrupamento_id">Agrupamento</label>
                        <select wire:model="assunto_agrupamento_id" class="form-control custom-select" id="assunto_agrupamento_id">
                            <option value="">Selecione...</option>
                            @foreach($agrupamentos_assunto as $agrupamento_assunto)
                            <option @if(old('assunto_agrupamento_id') == $agrupamento_assunto->agrupamento_assunto_id) selected @endif value="{{ $agrupamento_assunto->agrupamento_assunto_id }}">{{ $agrupamento_assunto->agrupamento_assunto_nome }}</option>
                            @endforeach
                        </select>
                        @error('assunto_agrupamento_id') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label for="assunto_nome">Nome da Assunto</label>
                        <textarea wire:model="assunto_nome" class="form-control" id="assunto_nome" cols="30" rows="3" placeholder="Digite o assunto solicitado...">{{ old('assunto_nome') }}</textarea>
                        @error('assunto_nome') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    @if(auth()->user()->admin)
                    <div class="form-group">
                        <label for="assunto_orgao_id">Orgão</label>
                        <select wire:model="assunto_orgao_id" class="form-control custom-select" id="assunto_orgao_id">
                            <option value="">Selecione...</option>
                            @foreach($orgaos as $orgao)
                            <option @if(old('assunto_orgao_id') == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                            @endforeach
                        </select>
                        @error('assunto_orgao_id') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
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
    @push('scripts')
        <script type="text/javascript">
            $(function(){
                //
            });
        </script>
    @endpush
</div>
