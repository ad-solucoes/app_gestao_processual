<?php

namespace App\Http\Livewire\Solicitacoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\SolicitacaoItemTemp;

class Temps extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'si_item';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;
    public $searchTerm = '';

    public $solicitacao;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(SolicitacaoItemTemp $item)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $itens = $item
            ->where('si_solicitacao_id', $this->solicitacao->solicitacao_id)
            ->search($this->searchTerm)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.solicitacoes.temps', [
            'itens' => $itens
        ]);
    }

    public function setPage($url)
    {
        $this->currentPage = explode('page=', $url)[1];

        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });
    }

    public function atualizando()
    {
        if($this->searchTerm){
            $this->currentPage = 1;
            $this->selectedRegisters = [];
            $this->selectAll = false;
        }
    }
}
