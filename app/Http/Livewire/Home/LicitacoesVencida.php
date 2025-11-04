<?php

namespace App\Http\Livewire\Home;

use Livewire\Component;
use Illuminate\Pagination\Paginator;

use App\Models\Licitacao;

class LicitacoesVencida extends Component
{
    public $currentPage = 1;

    public function render(Licitacao $licitacao)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $licitacoes = $licitacao
            ->orderBy('licitacao_data_inicio', 'asc')
            ->paginate(5)->onEachSide(0, 0);

        return view('livewire.home.licitacoes_vencida', [
            'licitacoes' => $licitacoes
        ]);
    }

    public function setPage($url)
    {
        $this->currentPage = explode('page=', $url)[1];

        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });
    }
}
