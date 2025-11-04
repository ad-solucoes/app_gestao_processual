<?php
namespace App\Services;
 
use Carbon\Carbon;
 
use App\Models\Notificacao;
use App\Models\Solicitacao;

class ResourcesService
{
    public function notificacoes_nao_lida()
    {
        return auth()
            ->user()
            ->unreadNotifications
            ->count();
    }

    public function solicitacoes_pendentes()
    {
        if(auth()->user()->admin){
            return Solicitacao::where('solicitacao_status', '1')
                ->count();
        }else{
            return Solicitacao::where('solicitacao_status', '1')
                ->where('solicitacao_orgao_id', auth()->user()->orgao_id)
                ->count();
        }       
    }

    public function solicitacoes_andamento()
    {
        if(auth()->user()->admin){
            return Solicitacao::where('solicitacao_status', '2')
                ->count();
        }else{
            return Solicitacao::where('solicitacao_status', '2')
                ->where('solicitacao_orgao_id', auth()->user()->orgao_id)
                ->count();
        }     
    }
}