<?php

namespace App\Http\Livewire\Permissoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use Spatie\Permission\Models\Permission as Permissao;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'name';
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

    public function render(Permissao $permissao)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        $permissoes = $permissao
            ->search($this->searchTerm)
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.permissoes.listagens', [
            'permissoes' => $permissoes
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
