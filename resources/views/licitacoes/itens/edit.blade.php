@extends('layouts.app')

@section('title', 'Licitações - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Licitações - Itens - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('licitacoes.itens.update', ['licitacao' => $licitacao->licitacao_id, 'item' => $item->li_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="li_item" class="col-sm-3 col-form-label text-right">Item Ref.: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="li_item" class="form-control" id="li_item" value="{{ old('li_item', $item->li_item) }}">
			@error('li_item') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="li_objeto" class="col-sm-3 col-form-label text-right">Descrição do Objeto: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="li_objeto" class="form-control" id="li_objeto" cols="30" rows="10">{{ old('li_objeto', $item->li_objeto) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">1000</span> caracteres restantes.</div>
			@error('li_objeto') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="li_unidade" class="col-sm-3 col-form-label text-right">Unidade: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="li_unidade" class="form-control" id="li_unidade" value="{{ old('li_unidade', $item->li_unidade) }}">
			@error('li_unidade') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="li_marca" class="col-sm-3 col-form-label text-right">Marca: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="li_marca" class="form-control" id="li_marca" value="{{ old('li_marca', $item->li_marca) }}">
			@error('li_marca') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="li_modelo" class="col-sm-3 col-form-label text-right">Modelo: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="li_modelo" class="form-control" id="li_modelo" value="{{ old('li_modelo', $item->li_modelo) }}">
			@error('li_modelo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="li_quantidade" class="col-sm-3 col-form-label text-right">Quantidade: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="number" name="li_quantidade" class="form-control" min="1" id="li_quantidade" value="{{ old('li_quantidade', $item->li_quantidade) }}">
			@error('li_quantidade') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="li_valor_unitario" class="col-sm-3 col-form-label text-right">Valor Unitário: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<input type="text" name="li_valor_unitario" class="form-control campoValor" id="li_valor_unitario" value="{{ old('li_valor_unitario', formatoValor($item->li_valor_unitario)) }}">
			@error('li_valor_unitario') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary" name="acao" value="novo"><i class="fa fa-check fa-fw"></i> Editar + NOVO Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<button type="submit" class="btn btn-primary" name="acao" value="sair"><i class="fa fa-check fa-fw"></i> Editar Registro + SAIR</button>
			<br/>
			<a class="btn btn-outline-danger mt-3" href="{{ route('licitacoes.show', ['licitacao' => $licitacao->licitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">	
		$(function(){
			var limite = 1000;
		    var totalCaracteres = $('#li_objeto').val().length;
		    var limite_inicial = limite - totalCaracteres;
		    $(".caracteres").text(limite_inicial);

		    $(document).on("input", "#li_objeto", function() {
		        var limite = 1000;
		        var informativo = "";
		        var caracteresDigitados = $(this).val().length;
		        var caracteresRestantes = limite - caracteresDigitados;

		        if (caracteresRestantes <= 0) {
		            var li_objeto = $("textarea[name=li_objeto]").val();
		            $("textarea[name=li_objeto]").val(li_objeto.substr(0, limite));
		            $(".caracteres").text("0 " + informativo);
		        } else {
		            $(".caracteres").text(caracteresRestantes + " " + informativo);
		        }
		    });
		});
	</script>
@endpush