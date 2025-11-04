<?php

namespace App\Http\Livewire\Licitacoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\LicitacaoItem;

class Itens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'li_item';
    public $sortDirection = 'asc';
    public $perPage = '25';
    public $currentPage = 1;
    public $searchTerm = '';

    public $licitacao;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(LicitacaoItem $item)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $itens = $item
            ->where('li_licitacao_id', $this->licitacao->licitacao_id)
            ->search($this->searchTerm)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.licitacoes.itens', [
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
