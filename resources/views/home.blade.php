@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .badge.dashboard{
            font-size: 14px;
            padding: 7px 15px 7px 15px;
            border-radius: 10px;
            font-weight: 400;
        }
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
    <div class="col-6">
        
    </div>
    <div class="col-6 text-right">
        [ Dashboard ]
    </div>
</div>

@if(auth()->user()->is_provisional)
<div class="alert alert-info mb-5" role="alert">
    <h4 class="alert-heading"><small>Olá</small> {{ auth()->user()->name }}<small>, sua senha é provisória!</small></h4>
    <p style="font-size: 16px;">Para acessar as demais áreas do sistema, você precisa alterar sua senha, pois a mesma é PROVISÓRIA. <b>Ao definir sua nova senha lembre que deve conter entre 5 e 8 caracteres!</b></p>
    <hr>
    <a href="{{ route('mudar_senha_provisoria') }}" class="btn btn-primary" role="button" aria-pressed="true"><i class="fa fa-lock fa-fw"></i> Mudar Senha Provisória</a>
</div>
@endif

<div class="row">
    <div class="col-3 text-center">
        <h1>{{ formatoId($solicitacoes_pendentes, 2) }}</h1>
        <h6 class="badge dashboard badge-danger">Solicitações PENDENTES</h6>
    </div>
    <div class="col-3 text-center">
        <h1>{{ formatoId($solicitacoes_andamento, 2) }}</h1>
        <h6 class="badge dashboard badge-warning">Solicitações EM ANDAMENTO</h6>
    </div>
    <div class="col-3 text-center">
        <h1>{{ formatoId($solicitacoes_processadas, 2) }}</h1>
        <h6 class="badge dashboard badge-primary">Solicitações PROCESSADAS</h6>
    </div>
    <div class="col-3 text-center">
        <h1>{{ formatoId($solicitacoes_encerradas, 2) }}</h1>
        <h6 class="badge dashboard badge-success">Solicitações ENCERRADAS</h6>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <canvas id="myChart1" width="200" height="200"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="myChart2" width="200" height="200"></canvas>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('myChart1');

        const myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Aquisição', 'Contratação', 'Convênio'],
                datasets: [{
                    label: '# of Votes',
                    data: [{{ $tipo['aquisicao'] }}, {{ $tipo['contratacao'] }}, {{ $tipo['convenio'] }}],
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                layout: {
                    padding: 25
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                responsive: true,
                plugins: {
                  legend: {
                    position: 'right',
                  },
                  subtitle: {
                    display: true,
                    text: 'Comparação entre os tipos de solicitação',
                    font: {
                        size: 14,
                    },
                    padding: {
                        bottom: 30
                    }
                  },
                  title: {
                    display: true,
                    font: {
                        size: 16,
                    },
                    padding: {
                        bottom: 3
                    },
                    text: 'Tipos de Solicitação'
                  }
                }
            }
        });    

        const ctx2 = document.getElementById('myChart2');

        const myChart2 = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Licitado', 'Não Licitado'],
                datasets: [{
                    label: '# of Votes',
                    data: [{{ $licitacao['licitado'] }}, {{ $licitacao['nao_licitado'] }}],
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                layout: {
                    padding: 25
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                responsive: true,
                plugins: {
                  legend: {
                    position: 'right',
                    font: {
                        size: 18,
                    },
                  },
                  subtitle: {
                    display: true,
                    text: 'Comparação entre não e licitadas',
                    font: {
                        size: 14,
                    },
                    padding: {
                        bottom: 30
                    }
                  },
                  title: {
                    display: true,
                    font: {
                        size: 16,
                    },
                    padding: {
                        bottom: 3
                    },
                    text: 'Licitado X Não Licitado'
                  }
                }
            }
        });    
    </script>
    {{-- <script type="text/javascript">
        $(function(){
            //
        });
    </script> --}}
@endpush
