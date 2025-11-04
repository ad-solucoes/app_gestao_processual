<?php

namespace App\Http\Livewire\EnderecosEntrega;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\EnderecoEntrega;

class Listagens extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $sortBy = 'endereco_entrega_nome';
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

    public function render(EnderecoEntrega $endereco_entrega)
    {
        Paginator::currentPageResolver(function(){
            return $this->currentPage;
        });

        if(auth()->user()->admin == 1){
            $enderecos_entrega = $endereco_entrega
                ->search($this->searchTerm)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            $enderecos_entrega = $endereco_entrega
                ->search($this->searchTerm)
                ->where('endereco_entrega_orgao_id', auth()->user()->orgao_id)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        return view('livewire.enderecos_entrega.listagens', [
            'enderecos_entrega' => $enderecos_entrega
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
