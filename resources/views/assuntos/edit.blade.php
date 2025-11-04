@extends('layouts.app')

@section('title', 'Assuntos - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('assuntos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Cadastros - Assuntos - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Assunto</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('assuntos.update', ['assunto' => $assunto->assunto_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="assunto_agrupamento_id" class="col-sm-3 col-form-label text-right">Agrupamento: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="assunto_agrupamento_id" class="custom-select select2" id="assunto_agrupamento_id">
				<option value="">Selecione...</option>
				@foreach($agrupamentos_assunto as $agrupamento_assunto)
				<option @if(old('assunto_agrupamento_id', $assunto->assunto_agrupamento_id) == $agrupamento_assunto->agrupamento_assunto_id) selected @endif value="{{ $agrupamento_assunto->agrupamento_assunto_id }}">{{ $agrupamento_assunto->agrupamento_assunto_nome }}</option>
				@endforeach
			</select>
			@error('assunto_agrupamento_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Agrupamento de Assunto')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('agrupamentos-assunto.create')
		</div>
		@endcan
	</div>

	<div class="form-group row">
		<label for="assunto_nome" class="col-sm-3 col-form-label text-right">Assunto: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="assunto_nome" class="form-control" id="assunto_nome" cols="30" rows="3" placeholder="Digite o assunto solicitado...">{{ old('assunto_nome', $assunto->assunto_nome) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres">255</span> caracteres restantes.</div>
			@error('assunto_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row">
		<label for="assunto_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="assunto_orgao_id" class="custom-select select2" id="assunto_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('assunto_orgao_id', $assunto->assunto_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('assunto_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="assunto_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row mt-5">
		<label for="assunto_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="assunto_status" class="custom-select select2_single" id="assunto_status">
				<option @if(old('assunto_status', $assunto->assunto_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('assunto_status', $assunto->assunto_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('assuntos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){
			var limite = 255;
		    var totalCaracteres = $('#assunto_nome').val().length;
		    var limite_inicial = limite - totalCaracteres;
		    $(".caracteres").text(limite_inicial);

		    $(document).on("input", "#assunto_nome", function() {
		        var limite = 255;
		        var informativo = "";
		        var caracteresDigitados = $(this).val().length;
		        var caracteresRestantes = limite - caracteresDigitados;

		        if (caracteresRestantes <= 0) {
		            var assunto_nome = $("textarea[name=assunto_nome]").val();
		            $("textarea[name=assunto_nome]").val(assunto_nome.substr(0, limite));
		            $(".caracteres").text("0 " + informativo);
		        } else {
		            $(".caracteres").text(caracteresRestantes + " " + informativo);
		        }
		    });

			window.livewire.on('openModalCreateAgrupamentoAssunto', () => {
				$('#exampleModalCreateAgrupamentoAssunto').modal('show');
			});
			window.livewire.on('closeModalCreateAgrupamentoAssunto', () => {
				$('#exampleModalCreateAgrupamentoAssunto').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#assunto_agrupamento_id').append('<option selected value="'+event.detail.agrupamento_assunto.agrupamento_assunto_id+'">'+event.detail.agrupamento_assunto.agrupamento_assunto_nome+'</option>');

				$('#assunto_agrupamento_id').select2({
					language: 'pt-BR',
					theme: 'bootstrap4',
					placeholder: 'Selecione...',
					allowClear: true
				});
			});
		});
	</script>
@endpush