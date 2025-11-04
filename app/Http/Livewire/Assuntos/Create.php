<?php

namespace App\Http\Livewire\Assuntos;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\Assunto;
use App\Models\AgrupamentoAssunto;
use App\Models\Orgao;

class Create extends Component
{
	public $assunto_nome;
    public $assunto_agrupamento_id;
    public $assunto_orgao_id;

    public function mount()
    {
        if(!auth()->user()->admin){
            $this->assunto_orgao_id = auth()->user()->orgao_id;
        }
    }

    public function render()
    {
        $agrupamentos_assunto = AgrupamentoAssunto::where('agrupamento_assunto_status', 1)->orderBy('agrupamento_assunto_nome')->get();
        $orgaos = Orgao::where('orgao_status', 1)->orderBy('orgao_nome')->get();

        return view('livewire.assuntos.create', [
            'agrupamentos_assunto' => $agrupamentos_assunto,
            'orgaos' => $orgaos
        ]);
    }

    private function resetInputFields(){
        $this->assunto_nome = '';
        $this->assunto_agrupamento_id = '';
        $this->assunto_orgao_id = '';
        $this->resetValidation();
    }

    protected $rules = [
        'assunto_agrupamento_id' => 'required',
        'assunto_orgao_id' => 'required',
        'assunto_nome' => 'required|unique:assuntos'
    ];

    protected $messages = [
        'assunto_nome.required' => 'O campo "Assunto" é obrigatório.',
        'assunto_nome.unique' => 'Este assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateAssunto');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $assunto = Assunto::Create($validatedData);
    
        if($assunto){
            Log::gerar_log('atividades', 'Cadastro de assunto '.$assunto->assunto_nome.', com ID #'.formatoId($assunto->assunto_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateAssunto');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['assunto' => $assunto]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }              
    }
}
