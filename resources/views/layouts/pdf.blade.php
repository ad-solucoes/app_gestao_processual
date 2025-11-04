<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>@yield('title') | @yield('document')</title>

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">

    <link rel="stylesheet" href="{{asset('css/pdf.css')}}">
    <style>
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
    </style>
    @stack('styles')
</head>
<body>
    <div id="header">
        <table class="tabela-cabecalho" width="100%">
            <tr>
                <td width="20%" align="left">
                    <img src="{{asset('images/logo1.png')}}" alt="" height="60">
                </td>
                <td align="center" width="50%">
                    <h3 style="margin-bottom: 0">ESTADO DE ALAGOAS</h3>
                    <h3 style="margin-bottom: 0;margin-top: 0">PREFEITURA MUN. DE BARRA DE SANTO ANTÔNIO</h3>
                    @if(auth()->user()->admin)
                    @if(isset($solicitacao))
                    <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $solicitacao->orgao->orgao_nome }}</h3>
                    {{ $solicitacao->orgao->orgao_endereco }}<br/>
                    @endif
                    @if(isset($processo))
                    <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ $processo->solicitacao->orgao->orgao_nome }}</h3>
                    {{ $processo->solicitacao->orgao->orgao_endereco }}<br/>
                    @endif
                    @else
                    <h3 style="margin-bottom: 0;margin-top: 0;text-transform: uppercase">{{ auth()->user()->orgao->orgao_nome }}</h3>
                    {{ auth()->user()->orgao->orgao_endereco }}<br/>
                    @endif
                    CNPJ: 12.262.713/0001-02
                </td>
                <td width="10%" align="right">
                </td>
            </tr>
        </table>
    </div>

    <div id="content">
        @yield('content')
    </div>
</body>
</html>