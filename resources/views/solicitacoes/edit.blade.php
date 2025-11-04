@extends('layouts.app')

@section('title', 'Solicitações - Editar')

@push('styles')
	<style>

	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('solicitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('solicitacoes.update', ['solicitacao' => $solicitacao->solicitacao_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="solicitacao_numero_oficio" class="col-sm-3 col-form-label text-right">Número do Ofício: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="solicitacao_numero_oficio" class="form-control" id="solicitacao_numero_oficio" value="{{ old('solicitacao_numero_oficio', $solicitacao->solicitacao_numero_oficio) }}">
			@error('solicitacao_numero_oficio') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="solicitacao_assunto" class="col-sm-3 col-form-label text-right">Assunto: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_assunto" class="form-control" id="solicitacao_assunto" cols="30" rows="3">{{ old('solicitacao_assunto', $solicitacao->solicitacao_assunto) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_assunto">255</span> caracteres restantes.</div>
			@error('solicitacao_assunto') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Assunto')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('assuntos.create')
			@livewire('assuntos.pesquisar')
		</div>
		@endcan
	</div>

	@if(auth()->user()->admin)
	<div class="form-group row mt-5">
		<label for="solicitacao_orgao_id" class="col-sm-3 col-form-label text-right">Órgão: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="solicitacao_orgao_id" class="custom-select select2" id="solicitacao_orgao_id">
				<option value="">Selecione...</option>
				@foreach($orgaos as $orgao)
				<option @if(old('solicitacao_orgao_id', $solicitacao->solicitacao_orgao_id) == $orgao->orgao_id) selected @endif value="{{ $orgao->orgao_id }}">{{ $orgao->orgao_nome }}</option>
				@endforeach
			</select>
			@error('solicitacao_orgao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>
	@else
	<input type="hidden" name="solicitacao_orgao_id" value="{{ auth()->user()->orgao_id }}">
	@endif

	<div class="form-group row mt-5">
		<label for="solicitacao_tipo" class="col-sm-3 col-form-label text-right">Tipo de Solicitação:</label>
		<div class="col-sm-6 input-group-form">
			<div class="custom-control custom-radio custom-control-inline">
				<input type="radio" id="aquisicao" name="solicitacao_tipo" class="custom-control-input solicitacao_tipo" value="1" @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '1') checked @endif>
				<label class="custom-control-label" for="aquisicao">Aquisição</label>
			</div>
			<div class="custom-control custom-radio custom-control-inline pt-1">
				<input type="radio" id="contratacao" name="solicitacao_tipo" class="custom-control-input solicitacao_tipo" value="2" @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '2') checked @endif>
				<label class="custom-control-label" for="contratacao">Contratação</label>
			</div>
			<div class="custom-control custom-radio custom-control-inline pt-1">
				<input type="radio" id="convenio" name="solicitacao_tipo" class="custom-control-input solicitacao_tipo" value="3" @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '3') checked @endif>
				<label class="custom-control-label" for="convenio">Convênio</label>
			</div><br/>
			@error('solicitacao_tipo') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row licitado_solicitacao" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '1' or old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '2') flex @else none @endif">
		<label for="solicitacao_licitado" class="col-sm-3 col-form-label text-right">Licitado?</label>
		<div class="col-sm-6 input-group-form">
			<div class="custom-control custom-radio custom-control-inline">
				<input type="radio" id="sim" name="solicitacao_licitado" class="custom-control-input solicitacao_licitado" value="1" @if(old('solicitacao_licitado', $solicitacao->solicitacao_licitado) == '1') checked @endif>
				<label class="custom-control-label" for="sim">Sim</label>
			</div>
			<div class="custom-control custom-radio custom-control-inline pt-1">
				<input type="radio" id="nao" name="solicitacao_licitado" class="custom-control-input solicitacao_licitado" value="0" @if(old('solicitacao_licitado', $solicitacao->solicitacao_licitado) == '0') checked @endif>
				<label class="custom-control-label" for="nao">Não</label>
			</div>
			@error('solicitacao_licitado') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5 licitacoes fornecedor" style="display: @if(old('solicitacao_licitado', $solicitacao->solicitacao_licitado ?? '') == '1' or old('solicitacao_tipo', $solicitacao->solicitacao_tipo ?? '') == '3') flex @else none @endif">
		<label for="solicitacao_fornecedor_id" class="col-sm-3 col-form-label text-right">Fornecedor: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="solicitacao_fornecedor_id" class="custom-select select2" id="solicitacao_fornecedor_id">
				<option value="">Selecione...</option>
				@foreach($fornecedores as $fornecedor)
				<option @if(old('solicitacao_fornecedor_id', $solicitacao->solicitacao_fornecedor_id) == $fornecedor->fornecedor_id) selected @endif value="{{ $fornecedor->fornecedor_id }}">{{ $fornecedor->fornecedor_nome }} [{{ $fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $fornecedor->fornecedor_documento_cpf : $fornecedor->fornecedor_documento_cnpj }}]</option>
				@endforeach
			</select>
			@error('solicitacao_fornecedor_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row licitacoes licitacao" style="display: @if(old('solicitacao_licitado', $solicitacao->solicitacao_licitado) == '1') flex @else none @endif">
		<label for="solicitacao_licitacao_id" class="col-sm-3 col-form-label text-right">Licitação: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="solicitacao_licitacao_id" class="custom-select select2" id="solicitacao_licitacao_id">
				@if(old('solicitacao_fornecedor_id', $solicitacao->solicitacao_fornecedor_id))
				<?php
				$licitacoes = \App\Models\Licitacao::where('licitacao_fornecedor_id', old('solicitacao_fornecedor_id', $solicitacao->solicitacao_fornecedor_id))->where('licitacao_status', 1)->orderBy('licitacao_data_inicio')->get();
				?>
				<option value="">Selecione...</option>
				@foreach($licitacoes as $licitacao)
				<option @if(old('solicitacao_licitacao_id', $solicitacao->solicitacao_licitacao_id) == $licitacao->licitacao_id) selected @endif value="{{ $licitacao->licitacao_id }}">{{ formatoData($licitacao->licitacao_data_inicio) }} - {{ $licitacao->licitacao_numero }} [{{ $licitacao->fornecedor->fornecedor_nome }}]</option>
				@endforeach
				@else
				<option value="">...</option>
				@endif
			</select>
			@error('solicitacao_licitacao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5 objeto_solicitado" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) != '3') flex @else none @endif">
		<label for="solicitacao_objeto" class="col-sm-3 col-form-label text-right">Objeto Solicitado: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_objeto" class="form-control" id="solicitacao_objeto" cols="30" rows="4">{{ old('solicitacao_objeto', $solicitacao->solicitacao_objeto) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_objeto">255</span> caracteres restantes.</div>
			@error('solicitacao_objeto') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row justificativa" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) != '3') flex @else none @endif">
		<label for="solicitacao_justificativa" class="col-sm-3 col-form-label text-right">Justificativa: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_justificativa" class="form-control" id="solicitacao_justificativa" cols="30" rows="8">{{ old('solicitacao_justificativa', $solicitacao->solicitacao_justificativa) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_justificativa">1000</span> caracteres restantes.</div>
			@error('solicitacao_justificativa') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row">
		<label for="solicitacao_fonte_recurso_id" class="col-sm-3 col-form-label text-right">Fonte de Recurso: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="solicitacao_fonte_recurso_id" class="custom-select select2" id="solicitacao_fonte_recurso_id">
				<option value="">Selecione...</option>
				@foreach($fontes_recurso as $fonte_recurso)
				<option @if(old('solicitacao_fonte_recurso_id', $solicitacao->solicitacao_fonte_recurso_id) == $fonte_recurso->fonte_recurso_id) selected @endif value="{{ $fonte_recurso->fonte_recurso_id }}">{{ $fonte_recurso->fonte_recurso_nome }}</option>
				@endforeach
			</select>
			@error('solicitacao_fonte_recurso_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Fonte de Recurso')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('fontes-recurso.create')
		</div>
		@endcan
	</div>

	<div class="form-group row mt-5 local_entrega" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) != '3') flex @else none @endif">
		<label for="solicitacao_local_entrega" class="col-sm-3 col-form-label text-right">Local da Entrega: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_local_entrega" class="form-control" id="solicitacao_local_entrega" cols="30" rows="3">{{ old('solicitacao_local_entrega', $solicitacao->solicitacao_local_entrega) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_local_entrega">255</span> caracteres restantes.</div>
			@error('solicitacao_local_entrega') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Endereco de Entrega')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('enderecos-entrega.create')
			@livewire('enderecos-entrega.pesquisar')
		</div>
		@endcan
	</div>

	<div class="form-group row demais_informacoes" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) != '3') flex @else none @endif">
		<label for="solicitacao_demais_informacoes" class="col-sm-3 col-form-label text-right">Demais Informações:</label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_demais_informacoes" class="form-control" id="solicitacao_demais_informacoes" cols="30" rows="4">{{ old('solicitacao_demais_informacoes', $solicitacao->solicitacao_demais_informacoes) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_demais_informacoes">255</span> caracteres restantes.</div>
			@error('solicitacao_demais_informacoes') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5 convenio" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '3') flex @else none @endif">
		<label for="solicitacao_tipo_documento_id" class="col-sm-3 col-form-label text-right">Tipo do Documento: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="solicitacao_tipo_documento_id" class="custom-select select2" id="solicitacao_tipo_documento_id">
				<option value="">Selecione...</option>
				@foreach($tipos_documento as $tipo_documento)
				<option @if(old('solicitacao_tipo_documento_id', $solicitacao->solicitacao_tipo_documento_id) == $tipo_documento->tipo_documento_id) selected @endif value="{{ $tipo_documento->tipo_documento_id }}">{{ $tipo_documento->tipo_documento_nome }}</option>
				@endforeach
			</select>
			@error('solicitacao_tipo_documento_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		@can('Adicionar Tipo de Documento')
		<div class="col-md-2" style="margin-left: -25px;">
			@livewire('tipos-documento.create')
		</div>
		@endcan
	</div>

	<div class="form-group row convenio" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '3') flex @else none @endif">
		<label for="solicitacao_numero_documento_pagamento" class="col-sm-3 col-form-label text-right">Número do Documento: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="solicitacao_numero_documento_pagamento" class="form-control" id="solicitacao_numero_documento_pagamento" value="{{ old('solicitacao_numero_documento_pagamento', $solicitacao->solicitacao_numero_documento_pagamento) }}">
			@error('solicitacao_numero_documento_pagamento') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row convenio" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '3') flex @else none @endif">
		<label for="solicitacao_valor_pagamento" class="col-sm-3 col-form-label text-right">Valor do Pagamento: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<input type="text" name="solicitacao_valor_pagamento" class="form-control campoValor" id="solicitacao_valor_pagamento" value="{{ old('solicitacao_valor_pagamento', formatoValor($solicitacao->solicitacao_valor_pagamento)) }}">
			@error('solicitacao_valor_pagamento') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row convenio" style="display: @if(old('solicitacao_tipo', $solicitacao->solicitacao_tipo) == '3') flex @else none @endif">
		<label for="solicitacao_observacao_pagamento" class="col-sm-3 col-form-label text-right">Observação para Pagamento: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<textarea name="solicitacao_observacao_pagamento" class="form-control" id="solicitacao_observacao_pagamento" cols="30" rows="3">{{ old('solicitacao_observacao_pagamento', $solicitacao->solicitacao_observacao_pagamento) }}</textarea>
			<div class="text-muted float-right"><span class="caracteres_observacao_pagamento">255</span> caracteres restantes.</div>
			@error('solicitacao_observacao_pagamento') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-5">
		<label for="solicitacao_data" class="col-sm-3 col-form-label text-right">Data da Solicitação: <span class="requerido"></span></label>
		<div class="col-sm-6">
			<div class="input-group">
				<div class="input-group-prepend">
					<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
				</div>
				<input type="text" name="solicitacao_data" class="form-control campoData calendario" id="solicitacao_data" value="{{ old('solicitacao_data', formatoData($solicitacao->solicitacao_data)) }}">
			</div>
			@error('solicitacao_data') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('solicitacoes.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});
		
		$(function(){
			window.livewire.on('openModalPesquisarAssunto', () => {
				$('#exampleModalPesquisarAssunto').modal('show');
			});
			window.livewire.on('closeModalPesquisarAssunto', () => {
				$('#exampleModalPesquisarAssunto').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_assunto').val(event.detail.assunto.assunto_nome);	
			});

			window.livewire.on('openModalCreateAssunto', () => {
				$('#exampleModalCreateAssunto').modal('show');
			});
			window.livewire.on('closeModalCreateAssunto', () => {
				$('#exampleModalCreateAssunto').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_assunto').val(event.detail.assunto.assunto_nome);
			});

			window.livewire.on('openModalPesquisarEnderecoEntrega', () => {
				$('#exampleModalPesquisarEnderecoEntrega').modal('show');
			});
			window.livewire.on('closeModalPesquisarEnderecoEntrega', () => {
				$('#exampleModalPesquisarEnderecoEntrega').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_local_entrega').val(event.detail.endereco_entrega.endereco_entrega_nome);	
			});

			window.livewire.on('openModalCreateEnderecoEntrega', () => {
				$('#exampleModalCreateEnderecoEntrega').modal('show');
			});
			window.livewire.on('closeModalCreateEnderecoEntrega', () => {
				$('#exampleModalCreateEnderecoEntrega').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_local_entrega').val(event.detail.endereco_entrega.endereco_entrega_nome);
			});

			var limite_assunto = 255;
		    var totalCaracteres_assunto = $('#solicitacao_assunto').val().length;
		    var limite_inicial_assunto = limite_assunto - totalCaracteres_assunto;
		    $(".caracteres_assunto").text(limite_inicial_assunto);

		    $(document).on("input", "#solicitacao_assunto", function() {
		        var informativo_assunto = "";
		        var caracteresDigitados_assunto = $(this).val().length;
		        var caracteresRestantes_assunto = limite_assunto - caracteresDigitados_assunto;

		        if (caracteresRestantes_assunto <= 0) {
		            var solicitacao_assunto = $("textarea[name=solicitacao_assunto]").val();
		            $("textarea[name=solicitacao_assunto]").val(solicitacao_assunto.substr(0, limite_assunto));
		            $(".caracteres_assunto").text("0 " + informativo_assunto);
		        } else {
		            $(".caracteres_assunto").text(caracteresRestantes_assunto + " " + informativo_assunto);
		        }
		    });

		    var limite_objeto = 255;
		    var totalCaracteres_objeto = $('#solicitacao_objeto').val().length;
		    var limite_inicial_objeto = limite_objeto - totalCaracteres_objeto;
		    $(".caracteres_objeto").text(limite_inicial_objeto);

		    $(document).on("input", "#solicitacao_objeto", function() {
		        var informativo_objeto = "";
		        var caracteresDigitados_objeto = $(this).val().length;
		        var caracteresRestantes_objeto = limite_objeto - caracteresDigitados_objeto;

		        if (caracteresRestantes_objeto <= 0) {
		            var solicitacao_objeto = $("textarea[name=solicitacao_objeto]").val();
		            $("textarea[name=solicitacao_objeto]").val(solicitacao_objeto.substr(0, limite_objeto));
		            $(".caracteres_objeto").text("0 " + informativo_objeto);
		        } else {
		            $(".caracteres_objeto").text(caracteresRestantes_objeto + " " + informativo_objeto);
		        }
		    });

		    var limite_justificativa = 1000;
		    var totalCaracteres_justificativa = $('#solicitacao_justificativa').val().length;
		    var limite_inicial_justificativa = limite_justificativa - totalCaracteres_justificativa;
		    $(".caracteres_justificativa").text(limite_inicial_justificativa);

		    $(document).on("input", "#solicitacao_justificativa", function() {
		        var informativo_justificativa = "";
		        var caracteresDigitados_justificativa = $(this).val().length;
		        var caracteresRestantes_justificativa = limite_justificativa - caracteresDigitados_justificativa;

		        if (caracteresRestantes_justificativa <= 0) {
		            var solicitacao_justificativa = $("textarea[name=solicitacao_justificativa]").val();
		            $("textarea[name=solicitacao_justificativa]").val(solicitacao_justificativa.substr(0, limite_justificativa));
		            $(".caracteres_justificativa").text("0 " + informativo_justificativa);
		        } else {
		            $(".caracteres_justificativa").text(caracteresRestantes_justificativa + " " + informativo_justificativa);
		        }
		    });

		    var limite_local_entrega = 255;
		    var totalCaracteres_local_entrega = $('#solicitacao_local_entrega').val().length;
		    var limite_inicial_local_entrega = limite_local_entrega - totalCaracteres_local_entrega;
		    $(".caracteres_local_entrega").text(limite_inicial_local_entrega);

		    $(document).on("input", "#solicitacao_local_entrega", function() {
		        var informativo_local_entrega = "";
		        var caracteresDigitados_local_entrega = $(this).val().length;
		        var caracteresRestantes_local_entrega = limite_local_entrega - caracteresDigitados_local_entrega;

		        if (caracteresRestantes_local_entrega <= 0) {
		            var solicitacao_local_entrega = $("textarea[name=solicitacao_local_entrega]").val();
		            $("textarea[name=solicitacao_local_entrega]").val(solicitacao_local_entrega.substr(0, limite_local_entrega));
		            $(".caracteres_local_entrega").text("0 " + informativo_local_entrega);
		        } else {
		            $(".caracteres_local_entrega").text(caracteresRestantes_local_entrega + " " + informativo_local_entrega);
		        }
		    });

		    var limite_demais_informacoes = 255;
		    var totalCaracteres_demais_informacoes = $('#solicitacao_demais_informacoes').val().length;
		    var limite_inicial_demais_informacoes = limite_demais_informacoes - totalCaracteres_demais_informacoes;
		    $(".caracteres_demais_informacoes").text(limite_inicial_demais_informacoes);

		    $(document).on("input", "#solicitacao_demais_informacoes", function() {
		        var informativo_demais_informacoes = "";
		        var caracteresDigitados_demais_informacoes = $(this).val().length;
		        var caracteresRestantes_demais_informacoes = limite_demais_informacoes - caracteresDigitados_demais_informacoes;

		        if (caracteresRestantes_demais_informacoes <= 0) {
		            var solicitacao_demais_informacoes = $("textarea[name=solicitacao_demais_informacoes]").val();
		            $("textarea[name=solicitacao_demais_informacoes]").val(solicitacao_demais_informacoes.substr(0, limite_demais_informacoes));
		            $(".caracteres_demais_informacoes").text("0 " + informativo_demais_informacoes);
		        } else {
		            $(".caracteres_demais_informacoes").text(caracteresRestantes_demais_informacoes + " " + informativo_demais_informacoes);
		        }
		    });

		    var limite_observacao_pagamento = 255;
		    var totalCaracteres_observacao_pagamento = $('#solicitacao_observacao_pagamento').val().length;
		    var limite_inicial_observacao_pagamento = limite_observacao_pagamento - totalCaracteres_observacao_pagamento;
		    $(".caracteres_observacao_pagamento").text(limite_inicial_observacao_pagamento);

		    $(document).on("input", "#solicitacao_observacao_pagamento", function() {
		        var informativo_observacao_pagamento = "";
		        var caracteresDigitados_observacao_pagamento = $(this).val().length;
		        var caracteresRestantes_observacao_pagamento = limite_observacao_pagamento_observacao_pagamento - caracteresDigitados_observacao_pagamento;

		        if (caracteresRestantes_observacao_pagamento <= 0) {
		            var solicitacao_observacao_pagamento = $("textarea[name=solicitacao_observacao_pagamento]").val();
		            $("textarea[name=solicitacao_observacao_pagamento]").val(solicitacao_observacao_pagamento.substr(0, limite_observacao_pagamento));
		            $(".caracteres_observacao_pagamento").text("0 " + informativo_observacao_pagamento);
		        } else {
		            $(".caracteres_observacao_pagamento").text(caracteresRestantes_observacao_pagamento + " " + informativo_observacao_pagamento);
		        }
		    });

			window.livewire.on('openModalCreateFonteRecurso', () => {
				$('#exampleModalCreateFonteRecurso').modal('show');
			});
			window.livewire.on('closeModalCreateFonteRecurso', () => {
				$('#exampleModalCreateFonteRecurso').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_fonte_recurso_id').append('<option selected value="'+event.detail.fonte_recurso.fonte_recurso_id+'">'+event.detail.fonte_recurso.fonte_recurso_nome+'</option>');

				$('#solicitacao_fonte_recurso_id').select2({
					language: 'pt-BR',
					theme: 'bootstrap4',
					placeholder: 'Selecione...',
					allowClear: true
				});
			});

			window.livewire.on('openModalCreateTipoDocumento', () => {
				$('#exampleModalCreateTipoDocumento').modal('show');
			});
			window.livewire.on('closeModalCreateTipoDocumento', () => {
				$('#exampleModalCreateTipoDocumento').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#solicitacao_tipo_documento_id').append('<option selected value="'+event.detail.tipo_documento.tipo_documento_id+'">'+event.detail.tipo_documento.tipo_documento_nome+'</option>');

				$('#solicitacao_tipo_documento_id').select2({
					language: 'pt-BR',
					theme: 'bootstrap4',
					placeholder: 'Selecione...',
					allowClear: true
				});
			});

			$('.solicitacao_tipo').on('click', function(){
				var id = $(this).val();

				if(id == '1' || id == '2'){
					$('.fornecedor').css('display', 'none');
					$('.licitado_solicitacao').css('display', 'flex');
					$('.objeto_solicitado').css('display', 'flex');
					$('.justificativa').css('display', 'flex');
					$('.local_entrega').css('display', 'flex');
					$('.demais_informacoes').css('display', 'flex');
					$('.convenio').css('display', 'none');
				}else{
					$('.fornecedor').css('display', 'flex');
					$('.licitado_solicitacao').css('display', 'none');
					$('.objeto_solicitado').css('display', 'none');
					$('.justificativa').css('display', 'none');
					$('.local_entrega').css('display', 'none');
					$('.demais_informacoes').css('display', 'none');

					$('.convenio').css('display', 'flex');

					$('.licitacao').css('display', 'none');
					// $('input[name="solicitacao_licitado"]').prop('checked', false);
				}
			});

			$('.solicitacao_licitado').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.licitacoes').css('display', 'flex');
				}else{
					$('.licitacoes').css('display', 'none');
				}
			});

			$('#solicitacao_fornecedor_id').on('change', function(e){
				var id = $(this).val();

				if(id != null){
					$.ajax({
						type: 'POST',
						url: "{{ route('ajaxRequest.fornecedores_licitacoes') }}",
						data: {id:id},
						dataType: 'TEXT',
						success:function(data){
							$('#solicitacao_licitacao_id').html(data);

							$('#solicitacao_licitacao_id').select2({
								language: 'pt-BR',
								theme: 'bootstrap4',
								placeholder: 'Selecione...',
								allowClear: true
							});

						}
					});
				}				
			});
		});
	</script>
@endpush