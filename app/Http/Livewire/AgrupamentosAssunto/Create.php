<?php

namespace App\Http\Livewire\AgrupamentosAssunto;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\AgrupamentoAssunto;

class Create extends Component
{
	public $agrupamento_assunto_nome;

    public function render()
    {
        return view('livewire.agrupamentos_assunto.create');
    }

    private function resetInputFields(){
        $this->agrupamento_assunto_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'agrupamento_assunto_nome' => 'required|unique:agrupamentos_assunto'
    ];

    protected $messages = [
        'agrupamento_assunto_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'agrupamento_assunto_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateAgrupamentoAssunto');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $agrupamento_assunto = AgrupamentoAssunto::Create($validatedData);

        if($agrupamento_assunto){
            Log::gerar_log('atividades', 'Cadastro de agrupamento de assunto '.$agrupamento_assunto->agrupamento_assunto_nome.', com ID #'.formatoId($agrupamento_assunto->agrupamento_assunto_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateAgrupamentoAssunto');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('retorno', ['agrupamento_assunto' => $agrupamento_assunto]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }              
    }
}
