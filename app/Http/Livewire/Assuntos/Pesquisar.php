<?php

namespace App\Http\Livewire\Assuntos;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Assunto;
use App\Models\AgrupamentoAssunto;

class Pesquisar extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'assunto_nome';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;

    public $nome = '';
    public $agrupamento = '';
    public $listar_todos = '';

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
        if(!$this->search_teste){
            $assuntos = $assunto
                ->where('assunto_id', NULL)
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            if($this->listar_todos){
                $assuntos = $assunto
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }else{
                $assuntos = $assunto
                    ->when($this->nome, function($query){
                        return $query->where('assunto_nome', 'like', '%'.$this->nome.'%');
                    })
                    ->when($this->agrupamento, function($query){
                        return $query->where('assunto_agrupamento_id', $this->agrupamento);
                    })
                    ->orderBy($this->sortBy, $this->sortDirection)
                    ->paginate($this->perPage);
            }
        }

        $agrupamentos_assunto = AgrupamentoAssunto::where('agrupamento_assunto_status', 1)->orderBy('agrupamento_assunto_nome')->get();

        return view('livewire.assuntos.pesquisar', [
            'assuntos' => $assuntos,
            'agrupamentos_assunto' => $agrupamentos_assunto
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
    	$this->emit('openModalPesquisarAssunto');
    }

    public function cancel()
    {
        $this->limpar();
    }

    public function resultado()
    {
        if(!empty($this->nome) or !empty($this->agrupamento) or !empty($this->listar_todos)){
            $this->search_teste = true;
        }else{
            $this->search_teste = false;
        }
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->nome = '';
        $this->agrupamento = '';
        $this->listar_todos = '';
    }

    public function selecionar($id)
    {   
        $assunto = Assunto::where('assunto_id', $id)
            ->first();
        
        $this->dispatchBrowserEvent('retorno', ['assunto' => $assunto]);
        $this->emit('closeModalPesquisarAssunto');
        $this->limpar();
    }
}
