@extends('layouts.app')

@section('title', 'Licitações - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('licitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Licitações - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Licitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('licitacoes.update', ['licitacao' => $licitacao->licitacao_id]) }}" method="post" class="form-padrao" enctype="multipart/form-data" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="licitacao_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="licitacao_orgao_id" class="custom-select select2" id="licitacao_orgao_id">
				<option value="">Todos os Órgãos</option>
				@foreach($orgaos as $orgao)
				<option @if(old('licitacao_orgao_id', $licitacao->licitacao_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('licitacao_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="licitacao_fornecedor_id" class="col-sm-3 col-form-label text-right">Fornecedor: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="licitacao_fornecedor_id" class="custom-select select2" id="licitacao_fornecedor_id">
				<option value="">Selecione...</option>
				@foreach($fornecedores as $fornecedor)
				<option @if(old('licitacao_fornecedor_id', $licitacao->licitacao_fornecedor_id) == $fornecedor->fornecedor_id) selected @endif value="{{ $fornecedor->fornecedor_id }}">{{ $fornecedor->fornecedor_nome }} [{{ $fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $fornecedor->fornecedor_documento_cpf : $fornecedor->fornecedor_documento_cnpj }}]</option>
				@endforeach
			</select>
			@error('licitacao_fornecedor_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	<div class="form-group row">
		<label for="licitacao_representante_nome" class="col-sm-3 col-form-label text-right">Representante | Nome: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="licitacao_representante_nome" class="form-control" id="licitacao_representante_nome" value="{{ old('licitacao_representante_nome', $licitacao->licitacao_representante_nome) }}">
			@error('licitacao_representante_nome') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="licitacao_representante_cpf" class="col-sm-3 col-form-label text-right">Representante | CPF nº: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="licitacao_representante_cpf" class="form-control campoCpf" id="licitacao_representante_cpf" value="{{ old('licitacao_representante_cpf', $licitacao->licitacao_representante_cpf) }}">
			@error('licitacao_representante_cpf') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="licitacao_representante_rg" class="col-sm-3 col-form-label text-right">Representante | RG nº: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="licitacao_representante_rg" class="form-control" id="licitacao_representante_rg" value="{{ old('licitacao_representante_rg', $licitacao->licitacao_representante_rg) }}">
			@error('licitacao_representante_rg') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="licitacao_modalidade_id" class="col-sm-3 col-form-label text-right">Modalidade: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="licitacao_modalidade_id" class="custom-select select2" id="licitacao_modalidade_id">
				<option value="">Selecione...</option>
				@foreach($modalidades as $modalidade)
				<option @if(old('licitacao_modalidade_id', $licitacao->licitacao_modalidade_id) == $modalidade->modalidade_id) selected @endif value="{{ $modalidade->modalidade_id }}">{{ $modalidade->modalidade_nome }}</option>
				@endforeach
			</select>
			@error('licitacao_modalidade_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Modalidade')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('modalidades.create')
		</div>
		@endcan
	</div>

	<div class="form-group row mt-5">
		<label for="licitacao_numero" class="col-sm-3 col-form-label text-right">Número: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="licitacao_numero" class="form-control" id="licitacao_numero" value="{{ old('licitacao_numero', $licitacao->licitacao_numero) }}">
			@error('licitacao_numero') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="licitacao_ata_numero_ano" class="col-sm-3 col-form-label text-right">Ata nº/Ano:</label>
		<div class="form-item col-sm-6">
			<input type="text" name="licitacao_ata_numero_ano" class="form-control" id="licitacao_ata_numero_ano" value="{{ old('licitacao_ata_numero_ano', $licitacao->licitacao_ata_numero_ano) }}">
			@error('licitacao_ata_numero_ano') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="licitacao_data_inicio" class="col-sm-3 col-form-label text-right">Data Início: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<div class="input-group">
				<div class="input-group-prepend">
					<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
				</div>
				<input type="text" name="licitacao_data_inicio" class="form-control campoData calendario" id="licitacao_data_inicio" value="{{ old('licitacao_data_inicio', formatoData($licitacao->licitacao_data_inicio)) }}">
			</div>
			<span id="emailHelp" class="form-text text-muted">Informar a data de início da licitação. [Formato: dd/mm/yyyy]</span>
			@error('licitacao_data_inicio') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="licitacao_data_termino" class="col-sm-3 col-form-label text-right">Data Término: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<div class="input-group">
				<div class="input-group-prepend">
					<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
				</div>
				<input type="text" name="licitacao_data_termino" class="form-control campoData calendario" id="licitacao_data_termino" value="{{ old('licitacao_data_termino', formatoData($licitacao->licitacao_data_termino)) }}">
			</div>
			<span id="emailHelp" class="form-text text-muted">Informar a data de término da licitação. [Formato: dd/mm/yyyy]</span>
			@error('licitacao_data_termino') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="licitacao_contrato_upload" class="col-sm-3 col-form-label text-right">Upload do Contrato: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="file" name="licitacao_contrato_upload" class="form-control-file" id="licitacao_contrato_upload">
			<span id="emailHelp" class="form-text text-muted">Formato do arquivo: PDF | Tamanho máximo: 10MB</span>
			@error('licitacao_contrato_upload') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	@if($licitacao->licitacao_contrato_upload)
	<div class="form-group row" style="margin-top: -10px;">
		<div class="form-item col-sm-6 offset-sm-3">
			<a class="btn btn-secondary btn-sm" href="{{ url('storage/contratos/'.$licitacao->licitacao_contrato_upload) }}" target="_blank"><i class="fa fa-print fa-fw"></i> Imprimir PDF da Cópia do Contrato</a> | 
			<a class="btn btn-danger btn-sm" href="{{ route('licitacoes.excluir_copia', ['licitacao' => $licitacao->licitacao_id, 'fonte' => 'edit']) }}"><i class="fa fa-trash fa-fw"></i> Excluir Cópia</a>
		</div>
	</div>
	@endif

	<div class="form-group row mt-5">
		<label for="licitacao_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="licitacao_status" class="custom-select select2_single" id="licitacao_status">
				<option @if(old('licitacao_status', $licitacao->licitacao_status) == 1) selected @endif value="1">Ativo</option>
				<option @if(old('licitacao_status', $licitacao->licitacao_status) == 2) selected @endif value="2">Inativo</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('licitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$(function(){	
			window.livewire.on('openModalCreateModalidade', () => {
				$('#exampleModalCreateModalidade').modal('show');
			});
			window.livewire.on('closeModalCreateModalidade', () => {
				$('#exampleModalCreateModalidade').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#licitacao_modalidade_id').append('<option selected value="'+event.detail.modalidade.modalidade_id+'">'+event.detail.modalidade.modalidade_nome+'</option>');

				$('#licitacao_modalidade_id').select2({
					language: 'pt-BR',
					theme: 'bootstrap4',
					placeholder: 'Selecione...',
					allowClear: true
				});
			});
		});
	</script>
@endpush