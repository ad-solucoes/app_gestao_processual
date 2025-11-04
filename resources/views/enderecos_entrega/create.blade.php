@extends('layouts.app')

@section('title', 'Endereços de Entrega - Adicionar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('enderecos_entrega.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Endereços de Entrega - Adicionar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-plus fa-fw"></i> Adicionando Endereço de Entrega</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('enderecos_entrega.store') }}" method="post" class="form-padrao" autocomplete="off">
	@csrf

	<div class="form-group row">
		<label for="endereco_entrega_nome" class="col-sm-3 col-form-label text-right">Endereço de Entrega: <span class="requerido"></span></label>
		@if(auth()->user()->admin)
		<div class="form-item col-sm-6">
		@else
		<div class="col-sm-6">
		@endif
			<textarea name="endereco_entrega_nome" class="form-control" id="endereco_entrega_nome" cols="30" rows="3" placeholder="Endereço completo da entrega... [logradouro, número, bairro, cidade/uf]">{{ old('endereco_entrega_nome') }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">255</span> caracteres restantes.</div>
			@error('endereco_entrega_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row">
		<label for="endereco_entrega_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<select name="endereco_entrega_orgao_id" class="custom-select select2" id="endereco_entrega_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('endereco_entrega_orgao_id') == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('endereco_entrega_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="endereco_entrega_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row form-check mt-3">
	 	<div class="col-sm-6 offset-sm-3">
	        <input @if(old('endereco_entrega_padrao') == 1) checked @endif name="endereco_entrega_padrao" type="checkbox"  class="form-check-input" id="endereco_entrega_padrao" value="1">
	        <label class="form-check-label" for="endereco_entrega_padrao">Tornar este endereço padrão</label>
    	</div>
    </div>
	
	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Adicionar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('enderecos_entrega.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){		
			$(document).on("input", "#endereco_entrega_nome", function() {
		        var limite = 255;
		        var informativo = "";
		        var caracteresDigitados = $(this).val().length;
		        var caracteresRestantes = limite - caracteresDigitados;

		        if (caracteresRestantes <= 0) {
		            var endereco_entrega_nome = $("textarea[name=endereco_entrega_nome]").val();
		            $("textarea[name=endereco_entrega_nome]").val(endereco_entrega_nome.substr(0, limite));
		            $(".caracteres").text("0 " + informativo);
		        } else {
		            $(".caracteres").text(caracteresRestantes + " " + informativo);
		        }
		    });
		});
	</script>
@endpush