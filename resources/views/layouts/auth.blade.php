<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }} | @yield('title')</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('images/favicon/apple-icon-57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('images/favicon/apple-icon-60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('images/favicon/apple-icon-72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('images/favicon/apple-icon-76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('images/favicon/apple-icon-114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('images/favicon/apple-icon-120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('images/favicon/apple-icon-144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('images/favicon/apple-icon-152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('images/favicon/apple-icon-180x180.png')}}">
    <link rel="icon" type="image/png" sizes="192x192"  href="{{asset('images/favicon/android-icon-192x192.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('images/favicon/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{asset('images/favicon/favicon-96x96.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('images/favicon/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('images/favicon/manifest.json')}}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <!-- Fonts -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@200;300;400;600;700;900&display=swap" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap');

        body{
            font-family: 'Ubuntu', sans-serif;
            letter-spacing: -.2px;
            color: #333;
            background-color: #f0f0f0;
        }
        header{
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 45px;
            height: 100px;
        }
        header h2{margin-left: 10px}
        .navbar-sm{
            padding: 0px;
        }
        .navbar-sm .navbar-nav .nav-item{
            font-size: 15px;
        }
        .nav-item{
            font-size: 15px;
        }
        .navbar .dropdown-item{
            font-size: 15px;
        }
        .table tr th{font-size: 13px}
        .table tr td{font-size: 15px}
        .col-form-label{font-size: 15px;color: #999;}
        .invalid-feedback{font-size: 15px}
        .invalid-feedback.d-block{margin-top: 3px}
        .lista-exibir{font-size: 17px}
        .card-title{font-weight: bold;}
    </style>
    @toastr_css
    @stack('styles')
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="text-center" style="margin-top: 45px;margin-bottom: 25px;">
                    <img class="mb-3" src="{{asset('images/favicon/android-icon-192x192.png')}}" alt="" width="68">
                    <h1 class="m-0">{{ config('app.name') }}</h1>
                    <h5 class="m-0 text-muted">Controle de Instrução Processual</h5>
                </div>
            </div>
        </div>
    </div>

    @yield('content')

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="http://assets.locaweb.com.br/locastyle/3.10.1/javascripts/locastyle.js" type="text/javascript"></script>
    <script type="text/javascript">
        $('.campoData').mask('00/00/0000', {clearIfNotMatch: true});
        $('.campoHora').mask('00:00', {clearIfNotMatch: true});
        $('.campoHorario').mask('00:00:00', {clearIfNotMatch: true});
        $('.campoCpf').mask('000.000.000-00', {reverse: true, clearIfNotMatch: true});
        $('.campoNit').mask('000.00000.00-0', {reverse: true, clearIfNotMatch: true});
        $('.campoConta').mask("#.##0-0", {reverse: true});
        $('.campoAgencia').mask("0000-0", {reverse: true, clearIfNotMatch: true});
        $('.campoPorcentagem').mask("0##.00", {reverse: true, clearIfNotMatch: true});
        $('.campoValor').mask("#.##0,00", {reverse: true});
 
        var SPMaskBehavior = function (val) {
            return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
        },
        spOptions = {
            onKeyPress: function(val, e, field, options) {
                field.mask(SPMaskBehavior.apply({}, arguments), options);
            }
        , clearIfNotMatch: true};

        $('.campoContato').mask(SPMaskBehavior, spOptions);

        function maiuscula(z){
            v = z.value.toUpperCase();
            z.value = v;
        }
    </script>
    @toastr_js
    @toastr_render
    @stack('scripts')
</body>
</html>
