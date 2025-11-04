<?php

namespace App\Http\Livewire\Solicitacoes;

use Livewire\Component;
use Illuminate\Pagination\Paginator;
use Livewire\WithPagination;

use App\Models\Solicitacao;
use App\Models\Orgao;

class Pesquisar extends Component
{
    use WithPagination;

    protected $paginationTheme = 'pagination-personalize';

    public $search_teste = false;
    public $sortBy = 'solicitacao_data';
    public $sortDirection = 'asc';
    public $perPage = '10';
    public $currentPage = 1;

    public $numero = '';
    public $data = '';
    public $orgao = '';
    public $tipo = '';
    public $licitado = '';
    public $status;

    protected $listeners = [
        'refreshParent' => '$refresh'
    ];

    public function sortBy($field)
    {
        $this->sortDirection = $this->sortDirection == 'asc' ? 'desc' : 'asc';
        $this->sortBy = $field;
    }

    public function render(Solicitacao $solicitacao)
    {
        if(!$this->search_teste){
            $solicitacoes = $solicitacao
                ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                ->where('solicitacao_status', '2')
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }else{
            $solicitacoes = $solicitacao
                ->leftJoin('fornecedores', 'solicitacoes.solicitacao_fornecedor_id', '=', 'fornecedores.fornecedor_id')
                ->join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
                ->when($this->numero, function($query){
                    return $query->where('solicitacao_numero', 'like', '%'.$this->numero.'%');
                })
                ->when($this->data, function($query){
                    if(validateDate($this->data, 'd/m/Y')){
                        return $query->where('solicitacao_data', converteData($this->data));
                    }elseif(!validateDate($this->data, 'd/m/Y') and strlen($this->data) >= 10){
                        return $query->where('solicitacao_data', false);
                    }
                })
                ->when($this->orgao, function($query){
                    return $query->where('solicitacao_orgao_id', $this->orgao);
                })
                ->when($this->tipo, function($query){
                    return $query->where('solicitacao_tipo', $this->tipo);
                })
                ->when($this->licitado, function($query){
                    if($this->licitado == '2'){
                        $licitado = 0;
                    }else{
                        $licitado = $this->licitado;
                    }

                    return $query->where('solicitacao_licitado', 'like', '%'.$licitado.'%');
                })
                ->where('solicitacao_status', '2')
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage);
        }

        $orgaos = Orgao::select(['orgao_id', 'orgao_nome'])->join('solicitacoes', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')->where('orgao_status', 1)->orderBy('orgao_nome')->distinct('orgao_id')->get();

        return view('livewire.solicitacoes.pesquisar', [
            'orgaos' => $orgaos,
            'solicitacoes' => $solicitacoes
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
    	$this->emit('openModalPesquisarSolicitacao');
    }

    public function cancel()
    {
        $this->limpar();
    }

    public function resultado()
    {
        if(!empty($this->numero) or !empty($this->data) or !empty($this->orgao) or !empty($this->tipo) or !empty($this->licitado)){
            $this->search_teste = true;
        }else{
            $this->search_teste = false;
        }
    }

    public function limpar()
    {
        $this->search_teste = false;
        $this->numero = '';
        $this->data = '';
        $this->orgao = '';
        $this->tipo = '';
        $this->licitado = '';
        $this->status = '';
    }

    public function selecionar($id)
    {   
        $solicitacao = Solicitacao::join('orgaos', 'solicitacoes.solicitacao_orgao_id', '=', 'orgaos.orgao_id')
            ->where('solicitacao_id', $id)
            ->first();

        $solicitacao['solicitacao_data'] = formatoData($solicitacao->solicitacao_data);

        if($solicitacao->solicitacao_tipo == '1'){
            $solicitacao['tipo'] = 'Aquisição';
        }elseif($solicitacao->solicitacao_tipo == '2'){
            $solicitacao['tipo'] = 'Contratação';
        }elseif($solicitacao->solicitacao_tipo == '3'){
            $solicitacao['tipo'] = 'Convênio';
        }   

        if($solicitacao->solicitacao_licitado == 1){
            $solicitacao['licitado'] = 'SIM';
        }else{
            $solicitacao['licitado'] = 'NÃO';
        }        
        
        $this->dispatchBrowserEvent('retorno', ['solicitacao' => $solicitacao]);
        $this->emit('closeModalPesquisarSolicitacao');
        $this->limpar();
    }
}
