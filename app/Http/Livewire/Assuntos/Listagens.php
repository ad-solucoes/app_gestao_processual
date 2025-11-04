<?php

namespace App\Http\Livewire\Assuntos;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Assunto;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'assunto_nome';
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

    public function render(Assunto $assunto)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        if(auth()->user()->admin == 1){
            $assuntos = $assunto
                ->search($this->searchTerm)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            $assuntos = $assunto
                ->search($this->searchTerm)
                ->where('assunto_orgao_id', auth()->user()->orgao_id)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        return view('livewire.assuntos.listagens', [
            'assuntos' => $assuntos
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
