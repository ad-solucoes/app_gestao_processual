@extends('layouts.app')

@section('title', 'Processos - Editar')

@push('styles')
	<style>
		.col-form-label {
    		padding-top: 0;
    	}
    	.badge{
    		font-size: 12px;
    		font-weight: 500;
    	}
	</style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('processos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Processos - Editar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-pencil-alt fa-fw"></i> Editando Processo</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<form class="mt-5" action="{{ route('processos.update', ['processo' => $processo->processo_id]) }}" method="post" class="form-padrao" autocomplete="off">
	@csrf
	@method('PUT')

	<div class="form-group row">
		<label for="processo_solicitacao_id" class="col-sm-3 col-form-label text-right">Solicitação: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<select name="processo_solicitacao_id" class="custom-select select2" id="processo_solicitacao_id">
				<option value="">Selecione...</option>
				@if(old('processo_solicitacao_id', $processo->processo_solicitacao_id))
				<?php
				$solicitacao = \App\Models\Solicitacao::where('solicitacao_id', old('processo_solicitacao_id', $processo->processo_solicitacao_id))->first();
				?>
				<option selected value="{{ $solicitacao->solicitacao_id }}">{{ $solicitacao->solicitacao_numero }} - {{ formatoData($solicitacao->solicitacao_data) }} ({{ $solicitacao->orgao->orgao_nome }})</option>
				@endif
			</select>
			@error('processo_solicitacao_id') <span style="color: red">{{ $message }}</span>@enderror
		</div>
		<div class="col-md-3" style="margin-left: -15px;">
			@livewire('solicitacoes.pesquisar')
		</div>
	</div>

	<?php
	if(old('processo_solicitacao_id', $processo->processo_solicitacao_id)){
		$slt = \App\Models\Solicitacao::where('solicitacao_id', old('processo_solicitacao_id', $processo->processo_solicitacao_id))->first();

        if($slt->solicitacao_tipo == '1' or $slt->solicitacao_tipo == '2'){
            if($slt->solicitacao_licitado != 1){
                $tela = 'tela1';
            }else{
                $tela = 'tela2';
            }
        }else{
            $tela = 'tela3';
        }
	}else{
		$slt = [];
		$tela = '';
	}
	?>

	<div class="form-group row info-solicitacao" style="display: @if($slt) block @else none @endif">
		<div class="form-item col-sm-6 offset-sm-3">
			<table class="table table-sm">
				<tr>
					<th width="200" class="text-right">Número da Solicitação:</th>
					<td><span class="numero_solicitacao">{{ $slt->solicitacao_numero ?? '' }}</span></td>
				</tr>
				<tr>
					<th class="text-right">Data da Solicitação:</th>
					<td><span class="data_solicitacao">{{ $slt ? formatoData($slt->solicitacao_data) : '' }}</span></td>
				</tr>
				<tr>
					<th class="text-right">Órgão:</th>
					<td><span class="nome_orgao">{{ $slt->orgao->orgao_nome ?? '' }}</span></td>
				</tr>
				<tr>
					<th class="text-right">Tipo:</th>
					<?php
						if($slt and $slt->solicitacao_tipo == '1'){
				            $tipo = 'Aquisição';
				        }elseif($slt and $slt->solicitacao_tipo == '2'){
				            $tipo = 'Contratação';
				        }elseif($slt and $slt->solicitacao_tipo == '3'){
				            $tipo = 'Convênio';
				        } 
			    	?>
					<td><span class="tipo">{{ $tipo ?? '' }}</span></td>
				</tr>
				<tr>
					<th class="text-right">Licitado:</th>
					<?php
						if($slt and $slt->solicitacao_tipo == '1'){
				            $licitado = 'SIM';
				        }else{
				            $licitado = 'NÃO';
				        } 
			    	?>
					<td><span class="licitado">{{ $licitado ?? '' }}</span></td>
				</tr>
			</table>
		</div>
	</div>
	
	<div class="form-group row">
		<label for="processo_data" class="col-sm-3 col-form-label text-right">Data do Processo: <span class="requerido"></span></label>
		<div class="form-item col-sm-6">
			<div class="input-group">
				<div class="input-group-prepend">
					<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
				</div>
				<input type="text" name="processo_data" class="form-control campoData calendario" id="processo_data" value="{{ old('processo_data', formatoData($processo->processo_data)) }}">
			</div>
			@error('processo_data') <span style="color: red">{{ $message }}</span>@enderror
		</div>
	</div>

	<span id="tela1" style="display: @if($tela == 'tela1') block @else none @endif">

		<div class="form-group row mt-4">
			<div class="offset-sm-3 col-sm-6 ">
				<p><input type="checkbox" id="checkTodos" name="checkTodos"> Indisponibilizar Rito</p>
			</div>
		</div>		

		<h5 class="ml-5 mt-3">Rito do Processo</h5>

		<div class="form-group row mt-4">
			<label class="col-sm-3 col-form-label text-right">Despachar para Providências?<br/>[02]<br/><span class="badge badge-success">GABINETE DA PREFEITA</span><br/><span class="badge badge-danger">SMA/SETOR DE COMPRAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_despacho_providencias1" name="processo_despacho_providencias1" class="custom-control-input processo_despacho_providencias1" value="1" @if(old('processo_despacho_providencias1', $processo->processo_despacho_providencias1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_despacho_providencias1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_despacho_providencias1" name="processo_despacho_providencias1" class="custom-control-input processo_despacho_providencias1" value="0" @if(old('processo_despacho_providencias1', $processo->processo_despacho_providencias1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_despacho_providencias1">Não</label>
							</div>
							@error('processo_despacho_providencias1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_despacho_providencias" style="display: @if(old('processo_despacho_providencias1', $processo->processo_despacho_providencias1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_despacho_providencias1" class="">Data do Despacho: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_despacho_providencias1" class="form-control campoData calendario" id="processo_data_despacho_providencias1" value="{{ old('processo_data_despacho_providencias1', formatoData($processo->processo_data_despacho_providencias1)) }}">
						</div>
						@error('processo_data_despacho_providencias1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Solicitar Existência Orçamentária?<br/>[03]<br/><span class="badge badge-success">SMA/SETOR DE COMPRAS</span><br/><span class="badge badge-danger">SECRETARIA MUNICIPAL DE FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_solicitacao_orcamentaria1" name="processo_solicitacao_orcamentaria1" class="custom-control-input processo_solicitacao_orcamentaria1" value="1" @if(old('processo_solicitacao_orcamentaria1', $processo->processo_solicitacao_orcamentaria1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_solicitacao_orcamentaria1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_solicitacao_orcamentaria1" name="processo_solicitacao_orcamentaria1" class="custom-control-input processo_solicitacao_orcamentaria1" value="0" @if(old('processo_solicitacao_orcamentaria1', $processo->processo_solicitacao_orcamentaria1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_solicitacao_orcamentaria1">Não</label>
							</div>
							@error('processo_solicitacao_orcamentaria1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_solicitacao_orcamentaria" style="display: @if(old('processo_solicitacao_orcamentaria1', $processo->processo_solicitacao_orcamentaria1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_solicitacao_orcamentaria1" class="">Data da Solicitação: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_solicitacao_orcamentaria1" class="form-control campoData calendario" id="processo_data_solicitacao_orcamentaria1" value="{{ old('processo_data_solicitacao_orcamentaria1', formatoData($processo->processo_data_solicitacao_orcamentaria1)) }}">
						</div>
						@error('processo_data_solicitacao_orcamentaria1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Solicitar Execução?<br/>[04]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">GABINETE DA PREFEITA</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_solicitacao_execucao1" name="processo_solicitacao_execucao1" class="custom-control-input processo_solicitacao_execucao1" value="1" @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_solicitacao_execucao1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_solicitacao_execucao1" name="processo_solicitacao_execucao1" class="custom-control-input processo_solicitacao_execucao1" value="0" @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_solicitacao_execucao1">Não</label>
							</div>
							@error('processo_solicitacao_execucao1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_unidade_orc_id" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_unidade_orc_id1" style="display:inline">Unidade Orçamentária:</label>
						@can('Adicionar Unidade Orcamentaria')
						@livewire('unidades-orcamentaria.create', ['display' => 'inline'])
						@endcan
						<select name="processo_unidade_orc_id1" class="custom-select select2" id="processo_unidade_orc_id1">
							<option value="">Selecione...</option>
							@foreach($unidades_orcamentaria as $unidade_orcamentaria)
							<option @if(old('processo_unidade_orc_id1', $processo->processo_unidade_orc_id1) == $unidade_orcamentaria->unidade_orcamentaria_id) selected @endif value="{{ $unidade_orcamentaria->unidade_orcamentaria_id }}">{{ $unidade_orcamentaria->unidade_orcamentaria_codigo }} - {{ $unidade_orcamentaria->unidade_orcamentaria_nome }}</option>
							@endforeach
						</select>
						@error('processo_unidade_orc_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_projeto_at_id" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_projeto_at_id1" style="display:inline">Projeto Atividade:</label>
						@can('Adicionar Projeto Atividade')
						@livewire('projetos-atividade.create', ['display' => 'inline'])
						@endcan
						<select name="processo_projeto_at_id1" class="custom-select select2" id="processo_projeto_at_id1">
							<option value="">Selecione...</option>
							@foreach($projetos_atividade as $projeto_atividade)
							<option @if(old('processo_projeto_at_id1', $processo->processo_projeto_at_id1) == $projeto_atividade->projeto_atividade_id) selected @endif value="{{ $projeto_atividade->projeto_atividade_id }}">{{ $projeto_atividade->projeto_atividade_codigo }} - {{ $projeto_atividade->projeto_atividade_nome }}</option>
							@endforeach
						</select>
						@error('processo_projeto_at_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_elemento_desp_id" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_elemento_desp_id1" style="display:inline">Elemento de Despesa:</label>
						@can('Adicionar Elemento de Despesa')
						@livewire('elementos-despesa.create', ['display' => 'inline'])
						@endcan
						<select name="processo_elemento_desp_id1" class="custom-select select2" id="processo_elemento_desp_id1">
							<option value="">Selecione...</option>
							@foreach($elementos_despesa as $elemento_despesa)
							<option @if(old('processo_elemento_desp_id1', $processo->processo_elemento_desp_id1) == $elemento_despesa->elemento_despesa_id) selected @endif value="{{ $elemento_despesa->elemento_despesa_id }}">{{ $elemento_despesa->elemento_despesa_codigo }} - {{ $elemento_despesa->elemento_despesa_nome }}</option>
							@endforeach
						</select>
						@error('processo_elemento_desp_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_subelemento_desp_id" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_subelemento_desp_id1" style="display:inline">Subelemento de Despesa:</label>
						@can('Adicionar Subelemento de Despesa')
						@livewire('subelementos-despesa.create', ['display' => 'inline'])
						@endcan
						<select name="processo_subelemento_desp_id1" class="custom-select select2" id="processo_subelemento_desp_id1">
							<option value="">Selecione...</option>
							@foreach($subelementos_despesa as $subelemento_despesa)
							<option @if(old('processo_subelemento_desp_id1', $processo->processo_subelemento_desp_id1) == $subelemento_despesa->subelemento_despesa_id) selected @endif value="{{ $subelemento_despesa->subelemento_despesa_id }}">{{ $subelemento_despesa->subelemento_despesa_codigo }} - {{ $subelemento_despesa->subelemento_despesa_nome }}</option>
							@endforeach
						</select>
						@error('processo_subelemento_desp_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_programa_id" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_programa_id1" style="display:inline">Programa:</label>
						@can('Adicionar Programa')
						@livewire('programas.create', ['display' => 'inline'])
						@endcan
						<select name="processo_programa_id1" class="custom-select select2" id="processo_programa_id1">
							<option value="">Selecione...</option>
							@foreach($programas as $programa)
							<option @if(old('processo_programa_id1', $processo->processo_programa_id1) == $programa->programa_id) selected @endif value="{{ $programa->programa_id }}">{{ $programa->programa_codigo }} - {{ $programa->programa_nome }}</option>
							@endforeach
						</select>
						@error('processo_programa_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_data_solicitacao_execucao" style="display: @if(old('processo_solicitacao_execucao1', $processo->processo_solicitacao_execucao1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_solicitacao_execucao1" class="">Data da Solicitação: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_solicitacao_execucao1" class="form-control campoData calendario" id="processo_data_solicitacao_execucao1" value="{{ old('processo_data_solicitacao_execucao1', formatoData($processo->processo_data_solicitacao_execucao1)) }}">
						</div>
						@error('processo_data_solicitacao_execucao1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Despacho para Execução?<br/>[05]<br/><span class="badge badge-success">GABINETE DA PREFEITA</span><br/><span class="badge badge-danger">SECRETARIA MUNICIPAL DE FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_despacho_execucao1" name="processo_despacho_execucao1" class="custom-control-input processo_despacho_execucao1" value="1" @if(old('processo_despacho_execucao1', $processo->processo_despacho_execucao1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_despacho_execucao1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_despacho_execucao1" name="processo_despacho_execucao1" class="custom-control-input processo_despacho_execucao1" value="0" @if(old('processo_despacho_execucao1', $processo->processo_despacho_execucao1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_despacho_execucao1">Não</label>
							</div>
							@error('processo_despacho_execucao1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_despacho_execucao" style="display: @if(old('processo_despacho_execucao1', $processo->processo_despacho_execucao1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_despacho_execucao1" class="">Data da Autorização: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_despacho_execucao1" class="form-control campoData calendario" id="processo_data_despacho_execucao1" value="{{ old('processo_data_despacho_execucao1', formatoData($processo->processo_data_despacho_execucao1)) }}">
						</div>
						@error('processo_data_despacho_execucao1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Encaminhar para Requisitante?<br/>[06]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">UNIDADE REQUISITANTE</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_encaminhamento_unidade1" name="processo_encaminhamento_unidade1" class="custom-control-input processo_encaminhamento_unidade1" value="1" @if(old('processo_encaminhamento_unidade1', $processo->processo_encaminhamento_unidade1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_encaminhamento_unidade1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_encaminhamento_unidade1" name="processo_encaminhamento_unidade1" class="custom-control-input processo_encaminhamento_unidade1" value="0" @if(old('processo_encaminhamento_unidade1', $processo->processo_encaminhamento_unidade1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_encaminhamento_unidade1">Não</label>
							</div>
							@error('processo_encaminhamento_unidade1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_encaminhamento_unidade" style="display: @if(old('processo_encaminhamento_unidade1', $processo->processo_encaminhamento_unidade1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_encaminhamento_unidade1" class="">Data do Encaminhamento: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_encaminhamento_unidade1" class="form-control campoData calendario" id="processo_data_encaminhamento_unidade1" value="{{ old('processo_data_encaminhamento_unidade1', formatoData($processo->processo_data_encaminhamento_unidade1)) }}">
						</div>
						@error('processo_data_encaminhamento_unidade1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Solicitar Pagamento?<br/>[07]<br/><span class="badge badge-success">UNIDADE REQUISITANTE</span><br/><span class="badge badge-danger">SECRETARIA MUNINICPAL FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_solicitacao_pagamento1" name="processo_solicitacao_pagamento1" class="custom-control-input processo_solicitacao_pagamento1" value="1" @if(old('processo_solicitacao_pagamento1', $processo->processo_solicitacao_pagamento1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_solicitacao_pagamento1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_solicitacao_pagamento1" name="processo_solicitacao_pagamento1" class="custom-control-input processo_solicitacao_pagamento1" value="0" @if(old('processo_solicitacao_pagamento1', $processo->processo_solicitacao_pagamento1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_solicitacao_pagamento1">Não</label>
							</div>
							@error('processo_solicitacao_pagamento1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_tipo_documento_pagamento" style="display: @if(old('processo_solicitacao_pagamento1', $processo->processo_solicitacao_pagamento1) == '1') flex @else none @endif">
					<div class="col-md-6">
						<label for="processo_tipo_documento_id1" style="display:inline">Tipo de Documento:</label>
						@can('Adicionar Tipo de Documento')
						@livewire('tipos-documento.create', ['display' => 'inline'])
						@endcan
						<select name="processo_tipo_documento_id1" class="custom-select select2" id="processo_tipo_documento_id1">
							<option value="">Selecione...</option>
							@foreach($tipos_documento as $tipo_documento)
							<option @if(old('processo_tipo_documento_id1', $processo->processo_tipo_documento_id1) == $tipo_documento->tipo_documento_id) selected @endif value="{{ $tipo_documento->tipo_documento_id }}">{{ $tipo_documento->tipo_documento_nome }}</option>
							@endforeach
						</select>
						@error('processo_tipo_documento_id1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
					<div class="col-md-6">
						<label for="processo_numero_documento_pagamento1">Número do Documento:</label>
						<input type="text" name="processo_numero_documento_pagamento1" class="form-control" id="processo_numero_documento_pagamento1" value="{{ old('processo_numero_documento_pagamento1', $processo->processo_numero_documento_pagamento1) }}">
						@error('processo_numero_documento_pagamento1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_observacao_pagamento" style="display: @if(old('processo_solicitacao_pagamento1', $processo->processo_solicitacao_pagamento1) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_observacao_pagamento1">Observação:</label>
						<textarea name="processo_observacao_pagamento1" class="form-control" id="processo_observacao_pagamento1" cols="30" rows="3">{{ old('processo_observacao_pagamento1', $processo->processo_observacao_pagamento1) }}</textarea>
						<div class="text-muted float-right"><span class="caracteres_observacao_pagamento1">255</span> caracteres restantes.</div>
						@error('processo_observacao_pagamento1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_data_solicitacao_pagamento" style="display: @if(old('processo_solicitacao_pagamento1', $processo->processo_solicitacao_pagamento1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_solicitacao_pagamento1" class="">Data da Solicitação: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_solicitacao_pagamento1" class="form-control campoData calendario" id="processo_data_solicitacao_pagamento1" value="{{ old('processo_data_solicitacao_pagamento1', formatoData($processo->processo_data_solicitacao_pagamento1)) }}">
						</div>
						@error('processo_data_solicitacao_pagamento1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Encaminhar a Contabilidade?<br/>[08]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">SETOR DE CONTABILIDADE</span></label>
			<div class="col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_encaminhamento_contabilidade1" name="processo_encaminhamento_contabilidade1" class="custom-control-input processo_encaminhamento_contabilidade1" value="1" @if(old('processo_encaminhamento_contabilidade1', $processo->processo_encaminhamento_contabilidade1) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_encaminhamento_contabilidade1">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_encaminhamento_contabilidade1" name="processo_encaminhamento_contabilidade1" class="custom-control-input processo_encaminhamento_contabilidade1" value="0" @if(old('processo_encaminhamento_contabilidade1', $processo->processo_encaminhamento_contabilidade1) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_encaminhamento_contabilidade1">Não</label>
							</div>
							@error('processo_encaminhamento_contabilidade1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_encaminhamento_contabilidade" style="display: @if(old('processo_encaminhamento_contabilidade1', $processo->processo_encaminhamento_contabilidade1) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_encaminhamento_contabilidade1" class="">Data do Encaminhamento: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_encaminhamento_contabilidade1" class="form-control campoData calendario" id="processo_data_encaminhamento_contabilidade1" value="{{ old('processo_data_encaminhamento_contabilidade1', formatoData($processo->processo_data_encaminhamento_contabilidade1)) }}">
						</div>
						@error('processo_data_encaminhamento_contabilidade1') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

	</span>

	<span id="tela2" style="display: @if($tela == 'tela2') block @else none @endif">

		<h5 class="ml-5 mt-5">Rito do Processo</h5>

		<div class="form-group row mt-4">
			<label class="col-sm-3 col-form-label text-right">Despachar para Providências?<br/>[02]<br/><span class="badge badge-success">GABINETE DA PREFEITA</span><br/><span class="badge badge-danger">SMA/SETOR DE COMPRAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_despacho_providencias2" name="processo_despacho_providencias2" class="custom-control-input processo_despacho_providencias2" value="1" @if(old('processo_despacho_providencias2', $processo->processo_despacho_providencias2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_despacho_providencias2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_despacho_providencias2" name="processo_despacho_providencias2" class="custom-control-input processo_despacho_providencias2" value="0" @if(old('processo_despacho_providencias2', $processo->processo_despacho_providencias2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_despacho_providencias2">Não</label>
							</div>
							@error('processo_despacho_providencias2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_despacho_providencias" style="display: @if(old('processo_despacho_providencias2', $processo->processo_despacho_providencias2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_despacho_providencias2" class="">Data do Despacho: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_despacho_providencias2" class="form-control campoData calendario" id="processo_data_despacho_providencias2" value="{{ old('processo_data_despacho_providencias2', formatoData($processo->processo_data_despacho_providencias2)) }}">
						</div>
						@error('processo_data_despacho_providencias2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Solicitar Execução?<br/>[03]<br/><span class="badge badge-success">SMA/SETOR DE COMPRAS</span><br/><span class="badge badge-danger">GABINETE DA PREFEITA</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_solicitacao_execucao2" name="processo_solicitacao_execucao2" class="custom-control-input processo_solicitacao_execucao2" value="1" @if(old('processo_solicitacao_execucao2', $processo->processo_solicitacao_execucao2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_solicitacao_execucao2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_solicitacao_execucao2" name="processo_solicitacao_execucao2" class="custom-control-input processo_solicitacao_execucao2" value="0" @if(old('processo_solicitacao_execucao2', $processo->processo_solicitacao_execucao2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_solicitacao_execucao2">Não</label>
							</div>
							@error('processo_solicitacao_execucao2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_solicitacao_execucao" style="display: @if(old('processo_solicitacao_execucao2', $processo->processo_solicitacao_execucao2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_solicitacao_execucao2" class="">Data da Solicitação: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_solicitacao_execucao2" class="form-control campoData calendario" id="processo_data_solicitacao_execucao2" value="{{ old('processo_data_solicitacao_execucao2', formatoData($processo->processo_data_solicitacao_execucao2)) }}">
						</div>
						@error('processo_data_solicitacao_execucao2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Despacho para Execução?<br/>[04]<br/><span class="badge badge-success">GABINETE DA PREFEITA</span><br/><span class="badge badge-danger">SECRETARIA MUNICIPAL DE FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_despacho_execucao2" name="processo_despacho_execucao2" class="custom-control-input processo_despacho_execucao2" value="1" @if(old('processo_despacho_execucao2', $processo->processo_despacho_execucao2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_despacho_execucao2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_despacho_execucao2" name="processo_despacho_execucao2" class="custom-control-input processo_despacho_execucao2" value="0" @if(old('processo_despacho_execucao2', $processo->processo_despacho_execucao2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_despacho_execucao2">Não</label>
							</div>
							@error('processo_despacho_execucao2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_despacho_execucao" style="display: @if(old('processo_despacho_execucao2', $processo->processo_despacho_execucao2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_despacho_execucao2" class="">Data do Despacho: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_despacho_execucao2" class="form-control campoData calendario" id="processo_data_despacho_execucao2" value="{{ old('processo_data_despacho_execucao2', formatoData($processo->processo_data_despacho_execucao2)) }}">
						</div>
						@error('processo_data_despacho_execucao2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Autorizar Fornecimento/Serviço?<br/>[05]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">SMA/SETOR DE COMPRAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_autorizacao_fornecimento_servico2" name="processo_autorizacao_fornecimento_servico2" class="custom-control-input processo_autorizacao_fornecimento_servico2" value="1" @if(old('processo_autorizacao_fornecimento_servico2', $processo->processo_autorizacao_fornecimento_servico2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_autorizacao_fornecimento_servico2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_autorizacao_fornecimento_servico2" name="processo_autorizacao_fornecimento_servico2" class="custom-control-input processo_autorizacao_fornecimento_servico2" value="0" @if(old('processo_autorizacao_fornecimento_servico2', $processo->processo_autorizacao_fornecimento_servico2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_autorizacao_fornecimento_servico2">Não</label>
							</div>
							@error('processo_autorizacao_fornecimento_servico2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_autorizacao_fornecimento_servico" style="display: @if(old('processo_autorizacao_fornecimento_servico2', $processo->processo_autorizacao_fornecimento_servico2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_autorizacao_fornecimento_servico2" class="">Data do Fornecimento/Serviço: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_autorizacao_fornecimento_servico2" class="form-control campoData calendario" id="processo_data_autorizacao_fornecimento_servico2" value="{{ old('processo_data_autorizacao_fornecimento_servico2', formatoData($processo->processo_data_autorizacao_fornecimento_servico2)) }}">
						</div>
						@error('processo_data_autorizacao_fornecimento_servico2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Encaminhar para Requisitante?<br/>[06]<br/><span class="badge badge-success">SMA/SETOR DE COMPRAS</span><br/><span class="badge badge-danger">UNIDADE REQUISITANTE</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_encaminhamento_unidade2" name="processo_encaminhamento_unidade2" class="custom-control-input processo_encaminhamento_unidade2" value="1" @if(old('processo_encaminhamento_unidade2', $processo->processo_encaminhamento_unidade2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_encaminhamento_unidade2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_encaminhamento_unidade2" name="processo_encaminhamento_unidade2" class="custom-control-input processo_encaminhamento_unidade2" value="0" @if(old('processo_encaminhamento_unidade2', $processo->processo_encaminhamento_unidade2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_encaminhamento_unidade2">Não</label>
							</div>
							@error('processo_encaminhamento_unidade2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_encaminhamento_unidade" style="display: @if(old('processo_encaminhamento_unidade2', $processo->processo_encaminhamento_unidade2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_encaminhamento_unidade2" class="">Data do Encaminhamento: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_encaminhamento_unidade2" class="form-control campoData calendario" id="processo_data_encaminhamento_unidade2" value="{{ old('processo_data_encaminhamento_unidade2', formatoData($processo->processo_data_encaminhamento_unidade2)) }}">
						</div>
						@error('processo_data_encaminhamento_unidade2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Solicitar Pagamento?<br/>[07]<br/><span class="badge badge-success">UNIDADE REQUISITANTE</span><br/><span class="badge badge-danger">SECRETARIA MUNINICPAL FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_solicitacao_pagamento2" name="processo_solicitacao_pagamento2" class="custom-control-input processo_solicitacao_pagamento2" value="1" @if(old('processo_solicitacao_pagamento2', $processo->processo_solicitacao_pagamento2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_solicitacao_pagamento2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_solicitacao_pagamento2" name="processo_solicitacao_pagamento2" class="custom-control-input processo_solicitacao_pagamento2" value="0" @if(old('processo_solicitacao_pagamento2', $processo->processo_solicitacao_pagamento2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_solicitacao_pagamento2">Não</label>
							</div>
							@error('processo_solicitacao_pagamento2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_tipo_documento_pagamento" style="display: @if(old('processo_solicitacao_pagamento2', $processo->processo_solicitacao_pagamento2) == '1') flex @else none @endif">
					<div class="col-md-6">
						<label for="processo_tipo_documento_id2" style="display:inline">Tipo de Documento:</label>
						@can('Adicionar Tipo de Documento')
						@livewire('tipos-documento.create', ['display' => 'inline'])
						@endcan
						<select name="processo_tipo_documento_id2" class="custom-select select2" id="processo_tipo_documento_id2">
							<option value="">Selecione...</option>
							@foreach($tipos_documento as $tipo_documento)
							<option @if(old('processo_tipo_documento_id2', $processo->processo_tipo_documento_id2) == $tipo_documento->tipo_documento_id) selected @endif value="{{ $tipo_documento->tipo_documento_id }}">{{ $tipo_documento->tipo_documento_nome }}</option>
							@endforeach
						</select>
						@error('processo_tipo_documento_id2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
					<div class="col-md-6">
						<label for="processo_numero_documento_pagamento2">Número do Documento:</label>
						<input type="text" name="processo_numero_documento_pagamento2" class="form-control" id="processo_numero_documento_pagamento2" value="{{ old('processo_numero_documento_pagamento2', $processo->processo_numero_documento_pagamento2) }}">
						@error('processo_numero_documento_pagamento2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_observacao_pagamento" style="display: @if(old('processo_solicitacao_pagamento2', $processo->processo_solicitacao_pagamento2) == '1') flex @else none @endif">
					<div class="col-md-12">
						<label for="processo_observacao_pagamento2">Observação:</label>
						<textarea name="processo_observacao_pagamento2" class="form-control" id="processo_observacao_pagamento2" cols="30" rows="3">{{ old('processo_observacao_pagamento2', $processo->processo_observacao_pagamento2) }}</textarea>
						<div class="text-muted float-right"><span class="caracteres_observacao_pagamento2">255</span> caracteres restantes.</div>
						@error('processo_observacao_pagamento2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
				<div class="row mt-3 processo_data_solicitacao_pagamento" style="display: @if(old('processo_solicitacao_pagamento2', $processo->processo_solicitacao_pagamento2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_solicitacao_pagamento2" class="">Data da Solicitação: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_solicitacao_pagamento2" class="form-control campoData calendario" id="processo_data_solicitacao_pagamento2" value="{{ old('processo_data_solicitacao_pagamento2', formatoData($processo->processo_data_solicitacao_pagamento2)) }}">
						</div>
						@error('processo_data_solicitacao_pagamento2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Encaminhar a Contabilidade?<br/>[08]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">SETOR DE CONTABILIDADE</span></label>
			<div class="col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_encaminhamento_contabilidade2" name="processo_encaminhamento_contabilidade2" class="custom-control-input processo_encaminhamento_contabilidade2" value="1" @if(old('processo_encaminhamento_contabilidade2', $processo->processo_encaminhamento_contabilidade2) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_encaminhamento_contabilidade2">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_encaminhamento_contabilidade2" name="processo_encaminhamento_contabilidade2" class="custom-control-input processo_encaminhamento_contabilidade2" value="0" @if(old('processo_encaminhamento_contabilidade2', $processo->processo_encaminhamento_contabilidade2) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_encaminhamento_contabilidade2">Não</label>
							</div>
							@error('processo_encaminhamento_contabilidade2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_encaminhamento_contabilidade" style="display: @if(old('processo_encaminhamento_contabilidade2', $processo->processo_encaminhamento_contabilidade2) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_encaminhamento_contabilidade2" class="">Data do Encaminhamento: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_encaminhamento_contabilidade2" class="form-control campoData calendario" id="processo_data_encaminhamento_contabilidade2" value="{{ old('processo_data_encaminhamento_contabilidade2', formatoData($processo->processo_data_encaminhamento_contabilidade2)) }}">
						</div>
						@error('processo_data_encaminhamento_contabilidade2') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

	</span>

	<span id="tela3" style="display: @if($tela == 'tela3') block @else none @endif">

		<h5 class="ml-5 mt-5">Rito do Processo</h5>

		<div class="form-group row mt-4">
			<label class="col-sm-3 col-form-label text-right">Despachar para Providências?<br/>[02]<br/><span class="badge badge-success">GABINETE DA PREFEITA</span><br/><span class="badge badge-danger">SECRETARIA MUNICIPAL DE FINANÇAS</span></label>
			<div class="form-item col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_despacho_providencias3" name="processo_despacho_providencias3" class="custom-control-input processo_despacho_providencias3" value="1" @if(old('processo_despacho_providencias3', $processo->processo_despacho_providencias3) == '1') checked @endif>
								<label class="custom-control-label" for="sim_despacho_providencias3">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_despacho_providencias3" name="processo_despacho_providencias3" class="custom-control-input processo_despacho_providencias3" value="0" @if(old('processo_despacho_providencias3', $processo->processo_despacho_providencias3) == '0') checked @endif>
								<label class="custom-control-label" for="nao_despacho_providencias3">Não</label>
							</div>
							@error('processo_despacho_providencias3') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_despacho_providencias" style="display: @if(old('processo_despacho_providencias3', $processo->processo_despacho_providencias3) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_despacho_providencias3" class="">Data do Despacho: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_despacho_providencias3" class="form-control campoData calendario" id="processo_data_despacho_providencias3" value="{{ old('processo_data_despacho_providencias3', formatoData($processo->processo_data_despacho_providencias3)) }}">
						</div>
						@error('processo_data_despacho_providencias3') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

		<div class="form-group row mt-5">
			<label class="col-sm-3 col-form-label text-right">Encaminhar a Contabilidade?<br/>[08]<br/><span class="badge badge-success">SECRETARIA MUNICIPAL DE FINANÇAS</span><br/><span class="badge badge-danger">SETOR DE CONTABILIDADE</span></label>
			<div class="col-sm-6">
				<div class="row">
					<div class="col-md-12">
						<div class="input-group-form">
							<div class="custom-control custom-radio custom-control-inline">
								<input type="radio" id="sim_processo_encaminhamento_contabilidade3" name="processo_encaminhamento_contabilidade3" class="custom-control-input processo_encaminhamento_contabilidade3" value="1" @if(old('processo_encaminhamento_contabilidade3', $processo->processo_encaminhamento_contabilidade3) == '1') checked @endif>
								<label class="custom-control-label" for="sim_processo_encaminhamento_contabilidade3">Sim</label>
							</div>
							<div class="custom-control custom-radio custom-control-inline pt-1">
								<input type="radio" id="nao_processo_encaminhamento_contabilidade3" name="processo_encaminhamento_contabilidade3" class="custom-control-input processo_encaminhamento_contabilidade3" value="0" @if(old('processo_encaminhamento_contabilidade3', $processo->processo_encaminhamento_contabilidade3) == '0') checked @endif>
								<label class="custom-control-label" for="nao_processo_encaminhamento_contabilidade3">Não</label>
							</div>
							@error('processo_encaminhamento_contabilidade3') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
						</div>
					</div>
				</div>
				<div class="row mt-3 processo_data_encaminhamento_contabilidade" style="display: @if(old('processo_encaminhamento_contabilidade3', $processo->processo_encaminhamento_contabilidade3) == '1') flex @else none @endif">
					<div class="col-md-5">
						<label for="processo_data_encaminhamento_contabilidade3" class="">Data do Encaminhamento: <span class="requerido"></span></label>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" id="basic-addon1"><i class="fa fa-calendar-alt"></i></span>
							</div>
							<input type="text" name="processo_data_encaminhamento_contabilidade3" class="form-control campoData calendario" id="processo_data_encaminhamento_contabilidade3" value="{{ old('processo_data_encaminhamento_contabilidade3', formatoData($processo->processo_data_encaminhamento_contabilidade3)) }}">
						</div>
						@error('processo_data_encaminhamento_contabilidade3') <span class="msg_error" style="color: red">{{ $message }}</span>@enderror
					</div>
				</div>
			</div>
		</div>

	</span>

	<div class="form-group row mt-5">
		<label for="processo_status" class="col-sm-3 col-form-label text-right">Status:</label>
		<div class="col-sm-6">
			<select name="processo_status" class="custom-select select2_single" id="processo_status">
				<option @if(old('processo_status', $processo->processo_status) == '1') selected @endif value="1">Tramitando</option>
				<option @if(old('processo_status', $processo->processo_status) == '2') selected @endif value="2">Concluído</option>
				<option @if(old('processo_status', $processo->processo_status) == '3') selected @endif value="3">Cancelado</option>
			</select>
		</div>
	</div>

	<div class="form-group row mt-4">
		<div class="col-sm-6 offset-sm-3 form-footer text-center">
			<input type="hidden" name="tela" value="{{ $tela }}" id="tela">
			<button type="submit" class="btn btn-primary btn-principal"><i class="fa fa-check fa-fw"></i> Editar Registro</button>
			<span>&nbsp;|&nbsp;</span>
			<a class="btn btn-outline-danger btn-principal" href="{{ route('processos.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
		</div>
	</div>
</form>
@endsection

@push('scripts')
	<script type="text/javascript">
		shortcut.add("F9",function() {
			$('#exampleModalPesquisarSolicitacao').modal('show');
		});
		
		$(function(){
			var checkTodos = $("#checkTodos");

			checkTodos.click(function () {
				if ( $(this).is(':checked') ){
					$('.nao').prop("checked", true);
					$('.sim').prop("checked", false);

					$('.processo_data_despacho_providencias').css('display', 'none');
					$('.processo_data_solicitacao_orcamentaria').css('display', 'none');
					$('.processo_unidade_orc_id').css('display', 'none');
					$('.processo_projeto_at_id').css('display', 'none');
					$('.processo_elemento_desp_id').css('display', 'none');
					$('.processo_subelemento_desp_id').css('display', 'none');
					$('.processo_programa_id').css('display', 'none');
					$('.processo_data_solicitacao_execucao').css('display', 'none');
					$('.processo_data_despacho_execucao').css('display', 'none');
					$('.processo_data_autorizacao_fornecimento_servico').css('display', 'none');
					$('.processo_data_encaminhamento_unidade').css('display', 'none');
					$('.processo_tipo_documento_id').css('display', 'none');
					$('.processo_numero_documento_pagamento').css('display', 'none');
					$('.processo_observacao_pagamento').css('display', 'none');
					$('.processo_data_solicitacao_pagamento').css('display', 'none');
					$('.processo_data_encaminhamento_contabilidade').css('display', 'none');

				}else{
					$('.sim').prop("checked", true);
					$('.nao').prop("checked", false);

					$('.processo_data_despacho_providencias').css('display', 'flex');
					$('.processo_data_solicitacao_orcamentaria').css('display', 'flex');
					$('.processo_unidade_orc_id').css('display', 'flex');
					$('.processo_projeto_at_id').css('display', 'flex');
					$('.processo_elemento_desp_id').css('display', 'flex');
					$('.processo_subelemento_desp_id').css('display', 'flex');
					$('.processo_programa_id').css('display', 'flex');
					$('.processo_data_solicitacao_execucao').css('display', 'flex');
					$('.processo_data_despacho_execucao').css('display', 'flex');
					$('.processo_data_autorizacao_fornecimento_servico').css('display', 'flex');
					$('.processo_data_encaminhamento_unidade').css('display', 'flex');
					$('.processo_tipo_documento_id').css('display', 'flex');
					$('.processo_numero_documento_pagamento').css('display', 'flex');
					$('.processo_observacao_pagamento').css('display', 'flex');
					$('.processo_data_solicitacao_pagamento').css('display', 'flex');
					$('.processo_data_encaminhamento_contabilidade').css('display', 'flex');
				}
			});
			
			var limite_observacao_pagamento1 = 255;
		    var totalCaracteres_observacao_pagamento1 = $('#processo_observacao_pagamento1').val().length;
		    var limite_inicial_observacao_pagamento1 = limite_observacao_pagamento1 - totalCaracteres_observacao_pagamento1;
		    $(".caracteres_observacao_pagamento1").text(limite_inicial_observacao_pagamento1);

		    $(document).on("input", "#processo_observacao_pagamento1", function() {
		        var informativo_observacao_pagamento1 = "";
		        var caracteresDigitados_observacao_pagamento1 = $(this).val().length;
		        var caracteresRestantes_observacao_pagamento1 = limite_observacao_pagamento1 - caracteresDigitados_observacao_pagamento1;

		        if (caracteresRestantes_observacao_pagamento1 <= 0) {
		            var processo_observacao_pagamento1 = $("textarea[name=processo_observacao_pagamento1]").val();
		            $("textarea[name=processo_observacao_pagamento1]").val(processo_observacao_pagamento1.substr(0, limite_observacao_pagamento1));
		            $(".caracteres_observacao_pagamento1").text("0 " + informativo_observacao_pagamento1);
		        } else {
		            $(".caracteres_observacao_pagamento1").text(caracteresRestantes_observacao_pagamento1 + " " + informativo_observacao_pagamento1);
		        }
		    });

		    var limite_observacao_pagamento2 = 255;
		    var totalCaracteres_observacao_pagamento2 = $('#processo_observacao_pagamento2').val().length;
		    var limite_inicial_observacao_pagamento2 = limite_observacao_pagamento2 - totalCaracteres_observacao_pagamento2;
		    $(".caracteres_observacao_pagamento2").text(limite_inicial_observacao_pagamento2);

		    $(document).on("input", "#processo_observacao_pagamento2", function() {
		        var informativo_observacao_pagamento2 = "";
		        var caracteresDigitados_observacao_pagamento2 = $(this).val().length;
		        var caracteresRestantes_observacao_pagamento2 = limite_observacao_pagamento2 - caracteresDigitados_observacao_pagamento2;

		        if (caracteresRestantes_observacao_pagamento2 <= 0) {
		            var processo_observacao_pagamento2 = $("textarea[name=processo_observacao_pagamento2]").val();
		            $("textarea[name=processo_observacao_pagamento2]").val(processo_observacao_pagamento2.substr(0, limite_observacao_pagamento2));
		            $(".caracteres_observacao_pagamento2").text("0 " + informativo_observacao_pagamento2);
		        } else {
		            $(".caracteres_observacao_pagamento2").text(caracteresRestantes_observacao_pagamento2 + " " + informativo_observacao_pagamento2);
		        }
		    });

			window.livewire.on('openModalPesquisarSolicitacao', () => {
				$('#exampleModalPesquisarSolicitacao').modal('show');
			});
			window.livewire.on('closeModalPesquisarSolicitacao', () => {
				$('#exampleModalPesquisarSolicitacao').modal('hide');
			});

			window.addEventListener('retorno', event => {
				$('#processo_solicitacao_id').append('<option selected value="'+event.detail.solicitacao.solicitacao_id+'">'+event.detail.solicitacao.solicitacao_numero+' - '+event.detail.solicitacao.solicitacao_data+' ['+event.detail.solicitacao.orgao_nome+']</option>');

				$('#processo_solicitacao_id').select2({
					language: 'pt-BR',
					theme: 'bootstrap4',
					placeholder: 'Selecione...',
					allowClear: true
				});

				console.log(event.detail.solicitacao);

				if(event.detail.solicitacao){
					$('.info-solicitacao').css('display', 'flex');
					$('.numero_solicitacao').html(event.detail.solicitacao.solicitacao_numero);
					$('.data_solicitacao').html(event.detail.solicitacao.solicitacao_data);
					$('.nome_orgao').html(event.detail.solicitacao.orgao_nome);
					$('.tipo').html(event.detail.solicitacao.tipo);
					$('.licitado').html(event.detail.solicitacao.licitado);
				}else{
					$('.info-solicitacao').css('display', 'none');
					$('.numero_solicitacao').html('');
					$('.data_solicitacao').html('');
					$('.nome_orgao').html('');
					$('.tipo').html('');
					$('.licitado').html('');
				}

				var id = event.detail.solicitacao.solicitacao_id;

				if(id != null){
					$('.msg_error').html('');
					$('.processo_data_despacho_providencias').css('display', 'flex');
					$('.processo_data_solicitacao_orcamentaria').css('display', 'flex');
					$('.processo_unidade_orcamentaria').css('display', 'flex');
					$('.processo_projeto_atividade').css('display', 'flex');
					$('.processo_elemento_despesa').css('display', 'flex');
					$('.processo_subelemento').css('display', 'flex');
					$('.processo_programa').css('display', 'flex');
					$('.processo_data_solicitacao_execucao').css('display', 'flex');
					$('.processo_data_despacho_execucao').css('display', 'flex');
					$('.processo_data_autorizacao_fornecimento_servico').css('display', 'flex');
					$('.processo_data_encaminhamento_unidade').css('display', 'flex');
					$('.processo_tipo_documento_pagamento').css('display', 'flex');
					$('.processo_numero_documento_pagamento').css('display', 'flex');
					$('.processo_observacao_pagamento').css('display', 'flex');
					$('.processo_data_solicitacao_pagamento').css('display', 'flex');
					$('.processo_data_encaminhamento_contabilidade').css('display', 'flex');

					$.ajax({
						type: 'POST',
						url: "{{ route('ajaxRequest.solicitacao_single') }}",
						data: {id:id},
						dataType: 'TEXT',
						success:function(data){
							$('#tela').val(data);

							if(data == 'tela1'){
								$('#tela1').css('display', 'block');
								$('#tela2').css('display', 'none');
								$('#tela3').css('display', 'none');
							}else if(data == 'tela2'){								
								$('#tela1').css('display', 'none');
								$('#tela2').css('display', 'block');
								$('#tela3').css('display', 'none');
							}else if(data == 'tela3'){	
								$('#tela1').css('display', 'none');
								$('#tela2').css('display', 'none');
								$('#tela3').css('display', 'block');
							}else{
								$('#tela1').css('display', 'none');
								$('#tela2').css('display', 'none');
								$('#tela3').css('display', 'none');
							}
						}
					});
				}else{
					$('#tela1').css('display', 'none');
					$('#tela2').css('display', 'none');
					$('#tela3').css('display', 'none');
				}			
			});

			window.livewire.on('openModalCreateTipoDocumento', () => {
				$('#exampleModalCreateTipoDocumento').modal('show');
			});
			window.livewire.on('closeModalCreateTipoDocumento', () => {
				$('#exampleModalCreateTipoDocumento').modal('hide');
			});

			window.addEventListener('retorno', event => {
				var tela = $('#tela').val();

				if(tela == 'tela1'){
					$('#processo_tipo_documento_id1').append('<option selected value="'+event.detail.tipo_documento.tipo_documento_id+'">'+event.detail.tipo_documento.tipo_documento_nome+'</option>');

					$('#processo_tipo_documento_id1').select2({
						language: 'pt-BR',
						theme: 'bootstrap4',
						placeholder: 'Selecione...',
						allowClear: true
					});
				}else if(tela == 'tela1'){
					$('#processo_tipo_documento_id2').append('<option selected value="'+event.detail.tipo_documento.tipo_documento_id+'">'+event.detail.tipo_documento.tipo_documento_nome+'</option>');

					$('#processo_tipo_documento_id2').select2({
						language: 'pt-BR',
						theme: 'bootstrap4',
						placeholder: 'Selecione...',
						allowClear: true
					});
				}				
			});
			
			$('.processo_despacho_providencias1, .processo_despacho_providencias2, .processo_despacho_providencias3').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_despacho_providencias').css('display', 'flex');
				}else{
					$('.processo_data_despacho_providencias').css('display', 'none');
				}
			});

			$('.processo_solicitacao_orcamentaria1, .processo_solicitacao_orcamentaria2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_solicitacao_orcamentaria').css('display', 'flex');
				}else{
					$('.processo_data_solicitacao_orcamentaria').css('display', 'none');
				}
			});

			$('.processo_solicitacao_execucao1, .processo_solicitacao_execucao2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_unidade_orcamentaria').css('display', 'flex');
					$('.processo_projeto_atividade').css('display', 'flex');
					$('.processo_elemento_despesa').css('display', 'flex');
					$('.processo_subelemento').css('display', 'flex');
					$('.processo_programa').css('display', 'flex');
					$('.processo_data_solicitacao_execucao').css('display', 'flex');
				}else{
					$('.processo_unidade_orcamentaria').css('display', 'none');
					$('.processo_projeto_atividade').css('display', 'none');
					$('.processo_elemento_despesa').css('display', 'none');
					$('.processo_subelemento').css('display', 'none');
					$('.processo_programa').css('display', 'none');
					$('.processo_data_solicitacao_execucao').css('display', 'none');
				}
			});

			$('.processo_despacho_execucao1, .processo_despacho_execucao2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_despacho_execucao').css('display', 'flex');
				}else{
					$('.processo_data_despacho_execucao').css('display', 'none');
				}
			});

			$('.processo_despacho_execucao1, .processo_despacho_execucao2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_despacho_execucao').css('display', 'flex');
				}else{
					$('.processo_data_despacho_execucao').css('display', 'none');
				}
			});

			$('.processo_autorizacao_fornecimento_servico1, .processo_autorizacao_fornecimento_servico2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_autorizacao_fornecimento_servico').css('display', 'flex');
				}else{
					$('.processo_data_autorizacao_fornecimento_servico').css('display', 'none');
				}
			});

			$('.processo_encaminhamento_unidade1, .processo_encaminhamento_unidade2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_encaminhamento_unidade').css('display', 'flex');
				}else{
					$('.processo_data_encaminhamento_unidade').css('display', 'none');
				}
			});

			$('.processo_solicitacao_pagamento1, .processo_solicitacao_pagamento2').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_tipo_documento_pagamento').css('display', 'flex');
					$('.processo_numero_documento_pagamento').css('display', 'flex');
					$('.processo_observacao_pagamento').css('display', 'flex');
					$('.processo_data_solicitacao_pagamento').css('display', 'flex');
				}else{
					$('.processo_tipo_documento_pagamento').css('display', 'none');
					$('.processo_numero_documento_pagamento').css('display', 'none');
					$('.processo_observacao_pagamento').css('display', 'none');
					$('.processo_data_solicitacao_pagamento').css('display', 'none');
				}
			});

			$('.processo_encaminhamento_contabilidade1, .processo_encaminhamento_contabilidade2, .processo_encaminhamento_contabilidade3').on('click', function(){
				var id = $(this).val();

				if(id == '1'){
					$('.processo_data_encaminhamento_contabilidade').css('display', 'flex');
				}else{
					$('.processo_data_encaminhamento_contabilidade').css('display', 'none');
				}
			});
		});
	</script>
@endpush