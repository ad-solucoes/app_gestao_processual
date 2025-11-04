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

    <!-- Styles -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('load-awesome-1.1.0/docs/assets/loaders.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css">

    @stack('styles')
    @livewireStyles
    @toastr_css
    <style>
        body{
            letter-spacing: -.3px;
            color: #444!important;
        }
        .titulo-card-body{
            background-color: rgba(0, 0, 0, 0.02);
            padding: 12px;
            margin-bottom: 5px;
            font-size: 20px;
            font-weight: 500;
        }
        .linha-divisor{
            border: 1px solid rgba(0, 0, 0, .02);
            margin: 45px 0;
        }
        .btn.btn-principal i{
            position: relative;
            margin-right: 15px;
        }
        .btn.btn-principal i:after{
            position: absolute;
            content: '';
            width: 2px;
            height: 25px;
            right: -7.5px;
            top: -6px;
            background-color: #000;
            opacity: .1;
        }
        .form-item{
            border-bottom: 1px solid rgba(0, 0, 0, .1);
            padding-bottom: 10px;
        }
        table thead.thead-dark tr th{font-weight: normal;font-size: 13px;}
        .area-identificacao{
            border-bottom: 2px solid rgba(0, 0, 0, .1);
            margin-bottom: 35px;
            padding: 20px 5px;
        }
        .form-footer{
            border-top: 2px solid rgba(0, 0, 0, .1);
            padding-top: 30px;
            margin-top: 10px;
        }
        .text-muted.text-navbar{
            color: rgba(255, 255, 255, 0.6)!important;
            margin-right: 5px;
            font-weight: 400!important;
            letter-spacing: .2px;
        }
        .form-control{
            transition: .5s;
            font-size: 15px;
        }
        .form-control:focus{
            background-color: #FFFCA9;
        }
        .hidden{
            display: none;
        }
        .nav-item.notificacoes > a.nav-link{
            position: relative;
            padding: 3px 0!important;
        }
        .nav-item.notificacoes > a.nav-link > span{
            position: absolute;
            display: inline-block;
            top: 0px;
            right: 0px;
        }
        .notificacoes .dropdown-menu .dropdown-header{
            font-size: 17px!important;
        }
        .notificacoes .dropdown-menu .dropdown-item{
            border-bottom: 1px solid rgba(0, 0, 0, .05);
        }

        .fab{
            position: fixed;
            bottom:20px;
            right:20px;
            z-index: 10;
        }

        .fab a.button{
            cursor: pointer;
            width: 48px;
            height: 48px;
            border-radius: 30px;
            background-color: #cb60b3;
            border: none;
            box-shadow: 0 1px 5px rgba(0,0,0,.4);
            font-size: 24px;
            color: white;

            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;

            -webkit-transition: .2s ease-out;
            -moz-transition: .2s ease-out;
            transition: .2s ease-out;
        }

        .fab a.button i.fa{
            font-size: 18px;
        }

        .fab a.button:focus{
            outline: none;
        }

        .fab a.button.main{
            position: absolute;
            width: 58px;
            height: 58px;
            border-radius: 30px;
            background-color: #7716ff;
            right: 0;
            bottom: 0;
            z-index: 20;
        }

        .fab a.button.main:before{
            content: '⏚';
        }

        .fab ul{
            position:absolute;
            bottom: 0;
            right: 3px;
            padding:0;
            padding-right:5px;
            margin:0;
            list-style:none;
            z-index:10;
            display: flex;
            flex-direction: column;
            justify-content: center;

            -webkit-transition: .2s ease-out;
            -moz-transition: .2s ease-out;
            transition: .2s ease-out;
        }

        .fab ul li{
            display: none;
            justify-content: flex-end;
            position: relative;
            margin-bottom: -10%;
            opacity: 0;

            -webkit-transition: .3s ease-out;
            -moz-transition: .3s ease-out;
            transition: .3s ease-out;
        }

        .fab ul li label{
            margin-right:10px;
            white-space: nowrap;
            display: none;
            margin-top: 10px;
            padding: 5px 8px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0,0,0,.2);
            border-radius:3px;
            height: 25px;
            font-size: 14px;
            pointer-events: none;
            opacity:0;

            -webkit-transition: .2s ease-out;
            -moz-transition: .2s ease-out;
            transition: .2s ease-out;
        }

        .fab.show a.button.main,
        .fab.show a.button.main{
            outline: none;
            background-color: #7716ff;
            box-shadow: 0 3px 8px rgba(0,0,0,.5);
        }

        .fab.show a.button.main:before,
        .fab.show a.button.main:before{
            content: '↑';
        }

        .fab.show a.button.main + ul,
        .fab.show a.button.main + ul{
            bottom: 70px;
        }

        .fab.show a.button.main + ul li,
        .fab.show a.button.main + ul li{
            margin-bottom: 10px;
            display: flex;
            opacity: 1;
        }

        .fab.show a.button.main + ul li:hover label,
        .fab.show a.button.main + ul li:hover label{
            display: block;
            opacity: 1;
        }
    </style>
    <style>
        .hidden{
            display: none;
        }
        .area-filtro{
            padding: 15px;
            border: 2px dashed rgba(0, 0, 0, .08);
        }
        .label-filtro{
            margin-right: 10px;
        }
        .custom-header {
            text-align: center;
            padding: 3px;
            background: #000;
            color: #fff;
        }
        input.search-input {
            box-sizing: border-box;
            -moz-box-sizing: border-box;
            width: 100%;
            margin-bottom: 5px;
            height: auto;
        }
        .ms-container {
            width: initial; 
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="{{ route('home') }}"><img src="{{asset('images/favicon/android-icon-192x192.png')}}" alt="" width="24" class="mr-1"> {{ config('app.name') }}</a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto px-3">
                
            </ul>
        </div>
        
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div style="width: 100%; display: flex;justify-content: center; align-items: center;color:#fff;gap:10px;font-size: 15px;">
            <div>
                @if(auth()->check())
                    @if(auth()->user()->admin)
                    <small class="text-muted text-navbar">Perfil: </small> <span class="font-weight-bold text-uppercase">Administrador</span><small class="text-muted text-navbar"> &nbsp;&nbsp;|&nbsp; Órgão: </small> <span class="font-weight-bold text-uppercase">{{ auth()->user()->orgao->orgao_nome }}</span>
                    @else
                    <small class="text-muted text-navbar">Perfil: </small> <span class="font-weight-bold text-uppercase">Unidade Requisitante</span><small class="text-muted text-navbar"> &nbsp;&nbsp;|&nbsp; Órgão: </small> <span class="font-weight-bold text-uppercase">{{ auth()->user()->orgao->orgao_nome }}</span>
                    @endif
                @endif
            </div>
        </div>
        <!-- Right Side Of Navbar -->
        <ul class="navbar-nav ml-auto">
            <!-- Authentication Links -->
            @guest
                @if (Route::has('login'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    </li>
                @endif
            @else
                @livewire('pesquisar')
                @livewire('notificacoes')
                <li class="nav-item dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        <img class="rounded-circle mr-1" src="{{ asset('images/user-perfil.png') }}" alt="" width="20" height="20"> {{ Auth::user()->name }}
                    </a>

                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        @can('Exibir Perfil do Usuario')
                        <a class="dropdown-item" href="{{ route('perfil_usuario') }}"><i class="fas fa-user fa-fw"></i> Perfil do Usuário</a>
                        @endcan
                        @can('Exibir Mudar Senha')
                        <a class="dropdown-item" href="{{ route('mudar_senha') }}"><i class="fas fa-lock fa-fw"></i> Mudar Senha</a>
                        @endcan
                        @can('Listar Log de Atividade Usuario')
                        <a class="dropdown-item" href="{{ route('logs_atividade_usuario') }}"><i class="fas fa-list fa-fw"></i> Logs de Atividade</a>
                        @endcan
                        <div class="dropdown-divider"></div>
                        @can('Listar Configuracao')
                        <a class="dropdown-item" href="{{ route('configuracoes') }}"><i class="fas fa-cog fa-fw"></i> Configurações</a>
                        <div class="dropdown-divider"></div>
                        @endcan
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt fa-fw"></i> Sair</a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </li>
            @endguest
        </ul>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                @include('layouts.menu')
            </nav>

            <main role="main" class="col-md-9 col-lg-10 px-4 ml-sm-auto mb-5">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/jquery.mask.min.js') }}"></script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('js/shortcut.js') }}"></script><!-- http://www.openjs.com/scripts/events/keyboard_shortcuts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.pt-BR.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/i18n/pt-BR.min.js"></script>
    @stack('scripts')
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.select2').select2({
            placeholder: 'Selecione...',
            language: 'pt-BR',
            tags: true,
            theme: 'bootstrap4',
            allowClear: true
        });

        $('.select2_single').select2({
            placeholder: 'Selecione...',
            language: 'pt-BR',
            tags: true,
            theme: 'bootstrap4',
            allowClear: false
        });

        $('.calendario').datepicker({
            format: "dd/mm/yyyy",
            language: "pt-BR",
            clearBtn: true,
            autoHide: true,
            autoclose: true,
            startView: 0
        });

        $('.campoData').mask('00/00/0000', {clearIfNotMatch: true});
        $('.campoSolicitacao').mask('0000000000', {clearIfNotMatch: true});
        $('.campoProcesso').mask('000000000000-00', {clearIfNotMatch: true});
        $('.campoDiaMes').mask('00/00', {clearIfNotMatch: true});
        $('.campoCompetencia').mask('00/0000', {clearIfNotMatch: true});
        $('.campoAno').mask('0000', {clearIfNotMatch: true});
        $('.campoDocumento').mask('000.000', {clearIfNotMatch: true});
        $('.campoHora').mask('00:00:00', {clearIfNotMatch: true});
        $('.campoCpf').mask('000.000.000-00', {reverse: true, clearIfNotMatch: true});
        $('.campoCnpj').mask('00.000.000/0000-00', {reverse: true, clearIfNotMatch: true});
        $('.campoValor').mask("#.##0,00", {reverse: true});
        $('.campoElementoDespesa').mask('0.0.0.0.00', {clearIfNotMatch: true});
        $('.campoSubelementoDespesa').mask('0.0.0.0.00.00', {clearIfNotMatch: true});

        var SPMaskBehavior = function (val) {
            return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
        },
        spOptions = {
            onKeyPress: function(val, e, field, options) {
                field.mask(SPMaskBehavior.apply({}, arguments), options);
            }
        , clearIfNotMatch: true};

        $('.campoContato').mask(SPMaskBehavior, spOptions);
        
        $('[data-toggle="tooltip"]').tooltip();
        $('[data-toggle="popover"]').popover({
            html: true,
            container: 'body'
        });

        function maiuscula(z){
            v = z.value.toUpperCase();
            z.value = v;
        }

        function minuscula(z){
            v = z.value.toLowerCase();
            z.value = v;
        }
    </script>
    @toastr_js
    @toastr_render
    @include('sweetalert::alert')
    @livewireScripts
    <script type="text/javascript">
        window.livewire.on('openModalPesquisar', () => {
            $('#exampleModalPesquisar').modal('show');
        });
        window.livewire.on('closeModalPesquisar', () => {
            $('#exampleModalPesquisar').modal('hide');
        });

        window.livewire.on('alert', param => {
            toastr[param['type']](param['title'],param['message'],param['type']);
        });
    </script>
</body>
</html>
