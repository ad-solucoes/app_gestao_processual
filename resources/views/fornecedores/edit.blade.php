@extends('layouts.app')

@section('title', 'Fornecedores - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('fornecedores.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Fornecedores - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Fornecedor</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('fornecedores.update', ['fornecedor' => $fornecedor->fornecedor_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="fornecedor_nome" class="col-sm-3 col-form-label text-right">Nome do Fornecedor: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="fornecedor_nome" class="form-control" id="fornecedor_nome" value="{{ old('fornecedor_nome', $fornecedor->fornecedor_nome) }}">
			@error('fornecedor_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="fornecedor_tipo_pessoa" class="col-sm-3 col-form-label text-right">Tipo de Pessoa: <span class="requerido"></span></label>
		<div class="col-sm-6 input-group-form">
			<div class="custom-control custom-radio custom-control-inline">
				<input type="radio" id="fisica" name="fornecedor_tipo_pessoa" class="custom-control-input fornecedor_tipo_pessoa" value="fisica" @if(old('fornecedor_tipo_pessoa', $fornecedor->fornecedor_tipo_pessoa) == 'fisica') checked @endif>
				<label class="custom-control-label" for="fisica">Física</label>
			</div>
			<div class="custom-control custom-radio custom-control-inline pt-1">
				<input type="radio" id="juridica" name="fornecedor_tipo_pessoa" class="custom-control-input fornecedor_tipo_pessoa" value="juridica" @if(old('fornecedor_tipo_pessoa', $fornecedor->fornecedor_tipo_pessoa) == 'juridica') checked @endif>
				<label class="custom-control-label" for="juridica">Jurídica</label>
			</div><br/>
			@error('fornecedor_tipo_pessoa') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row fisica" style="display: @if(old('fornecedor_tipo_pessoa', $fornecedor->fornecedor_tipo_pessoa) == 'fisica') flex @else none @endif">
		<label for="fornecedor_documento_cpf" class="col-sm-3 col-form-label text-right">CPF nº: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="fornecedor_documento_cpf" class="form-control campoCpf" id="fornecedor_documento_cpf" value="{{ old('fornecedor_documento_cpf', $fornecedor->fornecedor_documento_cpf) }}">
			@error('fornecedor_documento_cpf') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row juridica" style="display: @if(old('fornecedor_tipo_pessoa', $fornecedor->fornecedor_tipo_pessoa) == 'juridica') flex @else none @endif">
		<label for="fornecedor_documento_cnpj" class="col-sm-3 col-form-label text-right">CNPJ nº: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="fornecedor_documento_cnpj" class="form-control campoCnpj" id="fornecedor_documento_cnpj" value="{{ old('fornecedor_documento_cnpj', $fornecedor->fornecedor_documento_cnpj) }}">
			@error('fornecedor_documento_cnpj') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="fornecedor_endereco" class="col-sm-3 col-form-label text-right">Endereço: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="fornecedor_endereco" class="form-control" id="fornecedor_endereco" cols="30" rows="3">{{ old('fornecedor_endereco', $fornecedor->fornecedor_endereco) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">255</span> caracteres restantes.</div>
			@error('fornecedor_endereco') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="fornecedor_contato" class="col-sm-3 col-form-label text-right">Contato:</label>
		<div class="form-item col-sm-6">
			<input type="text" name="fornecedor_contato" class="form-control campoContato" id="fornecedor_contato" value="{{ old('fornecedor_contato', $fornecedor->fornecedor_contato) }}">
			@error('fornecedor_contato') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="fornecedor_email" class="col-sm-3 col-form-label text-right">E-mail:</label>
		<div class="form-item col-sm-6">
			<input type="text" name="fornecedor_email" class="form-control" id="fornecedor_email" value="{{ old('fornecedor_email', $fornecedor->fornecedor_email) }}">
			@error('fornecedor_email') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="fornecedor_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="fornecedor_status" class="custom-select select2_single" id="fornecedor_status">
				<option @if(old('fornecedor_status', $fornecedor->fornecedor_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('fornecedor_status', $fornecedor->fornecedor_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('fornecedores.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){
			var limite = 255;
		    var totalCaracteres = $('#fornecedor_endereco').val().length;
		    var limite_inicial = limite - totalCaracteres;
		    $(".caracteres").text(limite_inicial);

		    $(document).on("input", "#fornecedor_endereco", function() {
		        var limite = 255;
		        var informativo = "";
		        var caracteresDigitados = $(this).val().length;
		        var caracteresRestantes = limite - caracteresDigitados;

		        if (caracteresRestantes <= 0) {
		            var fornecedor_endereco = $("textarea[name=fornecedor_endereco]").val();
		            $("textarea[name=fornecedor_endereco]").val(fornecedor_endereco.substr(0, limite));
		            $(".caracteres").text("0 " + informativo);
		        } else {
		            $(".caracteres").text(caracteresRestantes + " " + informativo);
		        }
		    });
		    
			$('.fornecedor_tipo_pessoa').on('click', function(){
				$('.fisica').css('display', 'none').val('');
				$('.juridica').css('display', 'none').val('');

				if($(this).val() == 'fisica'){
					$('.fisica').css('display', 'flex');
					$('.juridica').css('display', 'none');
				}else{
					$('.fisica').css('display', 'none');
					$('.juridica').css('display', 'flex');
				}
			});
		});
	</script>
@endpush