<?php

namespace App\Http\Livewire\FontesRecurso;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\FonteRecurso;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'fonte_recurso_nome';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;
    public $searchTerm = '';

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(FonteRecurso $fonte_recurso)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        if(auth()->user()->admin == 1){
            $fontes_recurso = $fonte_recurso
                ->search($this->searchTerm)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            $fontes_recurso = $fonte_recurso
                ->search($this->searchTerm)
                ->where('fonte_recurso_orgao_id', auth()->user()->orgao_id)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        return view('livewire.fontes_recurso.listagens', [
            'fontes_recurso' => $fontes_recurso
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
