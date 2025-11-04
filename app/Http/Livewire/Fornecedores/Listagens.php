<?php

namespace App\Http\Livewire\Fornecedores;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Fornecedor;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'fornecedor_nome';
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

    public function render(Fornecedor $fornecedor)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $fornecedores = $fornecedor
            ->search($this->searchTerm)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.fornecedores.listagens', [
            'fornecedores' => $fornecedores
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
