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
    @section('header')
        
    @show

    @section('footer')
        
    @show

    <div id="content">
        @yield('content')
    </div>
</body>
</html>