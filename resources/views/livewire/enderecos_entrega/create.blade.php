<div>
	<button class="btn btn-link btn-btn" type="button" wire:click="create" data-toggle="tooltip" data-placement="right" title="Adicionar Endereco de Entrega"><i class="fas fa-plus fa-fw"></i> Opção</button> 

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="exampleModalCreateEnderecoEntrega" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><i class="fa fa-plus fa-fw"></i> Adicionar Endereco de Entrega</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true close-btn">×</span>
                    </button>
                </div>
               <div class="modal-body">
                    <div class="form-group">
                        <label for="endereco_entrega_nome">Nome da Endereco de Entrega</label>
                        <textarea wire:model="endereco_entrega_nome" class="form-control" id="endereco_entrega_nome" cols="30" rows="3" placeholder="Digite o endereço completo...">{{ old('endereco_entrega_nome') }}</textarea>
                        @error('endereco_entrega_nome') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    @if(auth()->user()->admin)
                    <div class="form-group">
                        <label for="endereco_entrega_orgao_id">Orgão</label>
                        <select wire:model="endereco_entrega_orgao_id" class="form-control custom-select" id="endereco_entrega_orgao_id">
                            <option value="">Selecione...</option>
                            @foreach($orgaos as $orgao)
                            <option @if(old('endereco_entrega_orgao_id') == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
                            @endforeach
                        </select>
                        @error('endereco_entrega_orgao_id') <small class="text-danger error" style="font-size: 14px">{{ $message }}</small>@enderror
                    </div>
                    @else
                    <input type="hidden" name="endereco_entrega_orgao_id" value="{{ auth()->user()->orgao_id }}">
                    @endif

                    <div class="form-group form-check mt-4">
                        <input wire:model="tornar_padrao" type="checkbox"  class="form-check-input" id="tornar_padrao" value="1">
                        <label class="form-check-label" for="tornar_padrao">Tornar este endereço padrão</label>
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

@push('scripts')
    <script type="text/javascript">
        $(function(){
            //
        });
    </script>
@endpush
