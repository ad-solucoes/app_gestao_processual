<div>
    <li class="nav-item dropdown notificacoes">
        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-bell"></i>
            <span class="badge badge-danger">{{ count($notificacoes) }}</span>
        </a>

        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown" style="width: 350px; max-width: 350px">
            <h5 class="dropdown-header">Notificações:</h5>
            <div class="dropdown-divider mb-0"></div>

            @if(count($notificacoes) > 0)
                @foreach($notificacoes as $notificacao)
                    @if($loop->iteration <= 5)
                    <button type="button" class="dropdown-item" wire:click.prevent="marcarLido('{{ $notificacao->id }}')">
                        <span style="display: block;white-space: normal">
                            <i class="text-{{ $notificacao->data['type'] }} {{ $notificacao->data['icon'] }}"></i> <b>&nbsp;{{ $notificacao->data['title'] }}</b>
                            @if($notificacao->data['description'] != '')
                            <span class="text-muted d-block">{{ $notificacao->data['description'] }}</span>
                            @endif
                        </span>
                        <small class="float-right text-muted">{{ tempoCorrido($notificacao->created_at) }}</small>
                    </button>   
                    @endif             
                @endforeach
            @else
                <button type="button" class="dropdown-item py-2">
                    <span>
                        Nenhuma notificação encontrada...
                    </span>
                </button>
            @endif
            <h5 class="dropdown-header mt-1 pb-1"><small>Total <span class="badge badge-danger pb-1">{{ count($notificacoes) }}</span> notificações</small></h5>
        </div>
    </li>
</div>

