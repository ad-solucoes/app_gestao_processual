<?php

namespace App\Http\Livewire\EnderecosEntrega;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\EnderecoEntrega;
use App\Models\Orgao;

class Create extends Component
{
	public $endereco_entrega_nome;
    public $endereco_entrega_orgao_id;
    public $tornar_padrao;

    public function mount()
    {
        if(!auth()->user()->admin){
            $this->endereco_entrega_orgao_id = auth()->user()->orgao_id;
        }
    }

    public function render()
    {
        $orgaos = Orgao::where('orgao_requisitante', 1)->where('orgao_status', 1)->orderBy('orgao_nome')->get();

        return view('livewire.enderecos_entrega.create', [
            'orgaos' => $orgaos
        ]);
    }

    private function resetInputFields(){
        $this->endereco_entrega_orgao_id = '';
        $this->endereco_entrega_nome = '';
        $this->tornar_padrao = '';
        $this->resetValidation();
    }

    protected $rules = [
        'endereco_entrega_orgao_id' => 'required',
        'endereco_entrega_nome' => 'required|max:255'
    ];

    protected $messages = [
        'endereco_entrega_nome.required' => 'O campo "Endereço de Entrega" é obrigatório.',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateEnderecoEntrega');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate();

        if($this->tornar_padrao){
            EnderecoEntrega::where('endereco_entrega_padrao', 1)->update([
                'endereco_entrega_padrao' => 0
            ]);
        }

        $endereco_entrega = new EnderecoEntrega();

        $endereco_entrega->endereco_entrega_orgao_id = $this->endereco_entrega_orgao_id;
        $endereco_entrega->endereco_entrega_nome = $this->endereco_entrega_nome;
        if($this->tornar_padrao){
            $endereco_entrega->endereco_entrega_padrao = 1;
        }     
        $endereco_entrega->created_user_id = auth()->user()->id;
        $endereco_entrega->save();
        
        if($endereco_entrega){
            Log::gerar_log('atividades', 'Cadastro de endereço de entrega '.$endereco_entrega->endereco_entrega_nome.', com ID #'.formatoId($endereco_entrega->endereco_entrega_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateEnderecoEntrega');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['endereco_entrega' => $endereco_entrega]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
