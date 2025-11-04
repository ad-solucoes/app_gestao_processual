<?php

namespace App\Http\Livewire\SubelementosDespesa;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\SubelementoDespesa;

class Create extends Component
{
    public $display;
	public $subelemento_despesa_codigo;
    public $subelemento_despesa_nome;

    public function render()
    {
        return view('livewire.subelementos_despesa.create');
    }

    private function resetInputFields(){
        $this->subelemento_despesa_codigo = '';
        $this->subelemento_despesa_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'subelemento_despesa_codigo' => 'required|unique:subelementos_despesa',
        'subelemento_despesa_nome' => 'required|unique:subelementos_despesa'
    ];

    protected $messages = [
        'subelemento_despesa_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'subelemento_despesa_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateSubelementoDespesa');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $subelemento_despesa = SubelementoDespesa::Create($validatedData);
        
        if($subelemento_despesa){
            Log::gerar_log('atividades', 'Cadastro de subelemento de despesa '.$subelemento_despesa->subelemento_despesa_nome.', com ID #'.formatoId($subelemento_despesa->subelemento_despesa_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateSubelementoDespesa');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['subelemento_despesa' => $subelemento_despesa]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
