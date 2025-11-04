<?php

namespace App\Http\Livewire\ElementosDespesa;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\ElementoDespesa;

class Create extends Component
{
    public $display;
	public $elemento_despesa_codigo;
    public $elemento_despesa_nome;

    public function render()
    {
        return view('livewire.elementos_despesa.create');
    }

    private function resetInputFields(){
        $this->elemento_despesa_codigo = '';
        $this->elemento_despesa_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'elemento_despesa_codigo' => 'required|unique:elementos_despesa',
        'elemento_despesa_nome' => 'required|unique:elementos_despesa'
    ];

    protected $messages = [
        'elemento_despesa_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'elemento_despesa_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateElementoDespesa');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $elemento_despesa = ElementoDespesa::Create($validatedData);
        
        if($elemento_despesa){
            Log::gerar_log('atividades', 'Cadastro de elemento de despesa '.$elemento_despesa->elemento_despesa_nome.', com ID #'.formatoId($elemento_despesa->elemento_despesa_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateElementoDespesa');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['elemento_despesa' => $elemento_despesa]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
