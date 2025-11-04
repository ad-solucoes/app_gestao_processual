@extends('layouts.app')

@section('title', 'Solicitações - Itens - Adicionar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Itens - Adicionar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Adicionando Item de Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('solicitacoes.itens.store', ['solicitacao' => $solicitacao->solicitacao_id]) }}" method="post" class="form-padrao" autocomplete="off" autocomplete="off">
	@csrf

	<div class="form-group row">
		<label for="si_item" class="col-sm-3 col-form-label text-right">Item Ref.: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="si_item" class="form-control" id="si_item" value="{{ old('si_item') }}">
			@error('si_item') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="si_objeto" class="col-sm-3 col-form-label text-right">Descrição do Objeto: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="si_objeto" class="form-control" id="si_objeto" cols="30" rows="10">{{ old('si_objeto') }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">1000</span> caracteres restantes.</div>
			@error('si_objeto') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="si_unidade" class="col-sm-3 col-form-label text-right">Unidade: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="si_unidade" class="form-control" id="si_unidade" value="{{ old('si_unidade') }}">
			@error('si_unidade') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="si_marca" class="col-sm-3 col-form-label text-right">Marca: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="si_marca" class="form-control" id="si_marca" value="{{ old('si_marca') }}">
			@error('si_marca') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="si_modelo" class="col-sm-3 col-form-label text-right">Modelo: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="si_modelo" class="form-control" id="si_modelo" value="{{ old('si_modelo') }}">
			@error('si_modelo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="si_quantidade" class="col-sm-3 col-form-label text-right">Quantidade: <span class="requerido"></span></label>
		@if($solicitacao->licitado == 1)
		<div class="form-item col-sm-6">
		@else
		<div class="col-sm-6">
		@endif
			<input type="number" name="si_quantidade" class="form-control" min="1" id="si_quantidade" value="{{ old('si_quantidade', 1) }}">
			@error('si_quantidade') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if($solicitacao->licitado == 1)
	<div class="form-group row">
		<label for="si_valor_unitario" class="col-sm-3 col-form-label text-right">Valor Unitário: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<input type="text" name="si_valor_unitario" class="form-control campoValor" id="si_valor_unitario" value="{{ old('si_valor_unitario') }}">
			@error('si_valor_unitario') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@endif
	
	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary" name="acao" value="novo"><i class="fa fa-check fa-fw"></i> Adicionar + NOVO Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<button type="submit" class="btn btn-primary" name="acao" value="sair"><i class="fa fa-check fa-fw"></i> Adicionar Registro + SAIR</button><br/>
			<a class="btn btn-outline-danger mt-3" href="{{ route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>		
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){
			$(document).on("input", "#si_objeto", function() {
		        var limite = 1000;
		        var informativo = "";
		        var caracteresDigitados = $(this).val().length;
		        var caracteresRestantes = limite - caracteresDigitados;

		        if (caracteresRestantes <= 0) {
		            var si_objeto = $("textarea[name=si_objeto]").val();
		            $("textarea[name=si_objeto]").val(si_objeto.substr(0, limite));
		            $(".caracteres").text("0 " + informativo);
		        } else {
		            $(".caracteres").text(caracteresRestantes + " " + informativo);
		        }
		    });
		});
	</script>
@endpush