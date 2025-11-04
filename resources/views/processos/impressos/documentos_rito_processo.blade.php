<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>adfasdfd</title>

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">

    <link rel="stylesheet" href="{{asset('css/pdf.css')}}">
    <style>
    	@page { margin: 25px 40px 25px 40px; }
        .texto-paragrafo{
            display: block;
            font-size: 13px;
        }
        .text-right{
            text-align: right;
        }
        .text-center{
            text-align: center;
        }
        .font-bold{
            font-weight: bold;
        }
        .text-uppercase{
            text-transform: uppercase;
        }
        .text-titulo{
            font-size: 14px;
            margin-bottom: 25px;
        }
        .mb-25{
            margin-bottom: 25px;
        }
        .area-tabela{
            padding: 15px;
            border: 2px solid rgba(0, 0, 0, .7);
        }
        .quebra{
			display: block;
		}
		.text-border{
			display: block;
			width: 100%;
			border: 2px solid $rgba(0, 0, 0, 0.6);
			padding: 5px;
			margin-top: 5px;
			margin-bottom: 25px;
		}
		.font-size-20{
			font-size: 20px;
		}
		.font-size-18{
			font-size: 18px;
		}
		.font-size-14{
			font-size: 14px;
		}
		table.table tr th{
			font-size: 13px;
			padding: 8px;
			line-height: 15px;
			vertical-align: middle;
		}
		table.table tr td{
			font-size: 12px;
			padding: 6px 8px;
			vertical-align: middle;
		}
		#content{
			width: 90%;
			margin: 25px auto;
		}
    </style>
    @stack('styles')
</head>
<body>
	@if($processo->processo_despacho_providencias)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('GABINETE_PREFEITA_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $orgao->orgao_nome }}</h3>
	            {{ $orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">
		@include('processos.impressos.documentos_rito.despacho_providencias', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_solicitacao_orcamentaria)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">Secretaria Municipal de Administração</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('SETOR_COMPRAS_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $orgao->orgao_nome }}</h3>
	            {{ $orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.solicitacao_orcamentaria', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_despacho_execucao)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('FINANCAS_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $orgao->orgao_nome }}</h3>
	            {{ $orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.pedido_autorizacao', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_autorizacao_fornecimento_servico)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('GABINETE_PREFEITA_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $orgao->orgao_nome }}</h3>
	            {{ $orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.resposta_autorizacao', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_encaminhamento_unidade)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('FINANCAS_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $orgao->orgao_nome }}</h3>
	            {{ $orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.encaminhamento_autorizacao', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_solicitacao_pagamento)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('FINANCAS_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $processo->solicitacao->orgao->orgao_nome }}</h3>
	            {{ $processo->solicitacao->orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.solicitacao_pagamento', ['orgao' => $orgao])
		<div style="page-break-after: always;"></div>
	</div>
	@endif

	@if($processo->processo_encaminhamento_contabilidade)
	<table class="tabela-cabecalho" width="100%">
	    <tr>
	        <td width="25%" align="left">
	            <img src="{{asset('images/logo1.png')}}" alt="" height="60">
	        </td>
	        <td align="center">
	            <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
	            <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
	            <?php
	            $orgao = \App\Models\Orgao::where('orgao_id', env('FINANCAS_ID'))->first();
	        	?>
	            <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $processo->solicitacao->orgao->orgao_nome }}</h3>
	            {{ $processo->solicitacao->orgao->orgao_endereco }}<br/>
	            CNPJ: 12.262.713/0001-02
	        </td>
	        <td width="15%"></td>
	    </tr>
	</table>

    <div id="content">		
		@include('processos.impressos.documentos_rito.encaminhamento_contabilidade', ['orgao' => $orgao])
	</div>
	@endif
</body>
</html>