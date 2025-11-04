<?php

namespace App\Http\Livewire\EnderecosEntrega;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\EnderecoEntrega;

class Pesquisar extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'endereco_entrega_nome';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;

    public $nome = '';
    public $listar_todos = '';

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
        if(!$this->search_teste){
            $enderecos_entrega = $endereco_entrega
                ->where('endereco_entrega_id', NULL)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            if($this->listar_todos){
                $enderecos_entrega = $endereco_entrega
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }else{
                $enderecos_entrega = $endereco_entrega
                    ->when($this->nome, function($query){
                        return $query->where('endereco_entrega_nome', 'like', '%'.$this->nome.'%');
                    })
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }
        }

        return view('livewire.enderecos_entrega.pesquisar', [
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

    public function create()
    {
    	$this->emit('openModalPesquisarEnderecoEntrega');
    }

    public function cancel()
    {
        $this->limpar();
    }

    public function resultado()
    {
        if(!empty($this->nome) or !empty($this->listar_todos)){
            $this->search_teste = true;
        }else{
            $this->search_teste = false;
        }
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->nome = '';
        $this->listar_todos = '';
    }

    public function selecionar($id)
    {   
        $endereco_entrega = EnderecoEntrega::where('endereco_entrega_id', $id)
            ->first();
        
        $this->dispatchBrowserEvent('retorno', ['endereco_entrega' => $endereco_entrega]);
        $this->emit('closeModalPesquisarEnderecoEntrega');
        $this->limpar();
    }
}
