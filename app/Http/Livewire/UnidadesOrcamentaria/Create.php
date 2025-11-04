<?php

namespace App\Http\Livewire\UnidadesOrcamentaria;

use Livewire\Component;
use App\Http\Controllers\LogController as Log;
use App\Models\UnidadeOrcamentaria;

class Create extends Component
{
    public $display;
	public $unidade_orcamentaria_codigo;
    public $unidade_orcamentaria_nome;

    public function render()
    {
        return view('livewire.unidades_orcamentaria.create');
    }

    private function resetInputFields(){
        $this->unidade_orcamentaria_codigo = '';
        $this->unidade_orcamentaria_nome = '';
        $this->resetValidation();
    }

    protected $rules = [
        'unidade_orcamentaria_nome' => 'required|unique:unidades_orcamentaria',
        'unidade_orcamentaria_codigo' => 'required|unique:unidades_orcamentaria'
    ];

    protected $messages = [
        'unidade_orcamentaria_nome.required' => 'O campo "Nome do Agrupamento de Assunto" é obrigatório.',
        'unidade_orcamentaria_nome.unique' => 'Esta agrupamento de assunto já está em uso.'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rules);
    }

    public function create()
    {
    	$this->emit('openModalCreateUnidadeOrcamentaria');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $validatedData = $this->validate();
        $validatedData['created_user_id'] = auth()->user()->id;

        $unidade_orcamentaria = UnidadeOrcamentaria::Create($validatedData);

        if($unidade_orcamentaria){
            Log::gerar_log('atividades', 'Cadastro de unidade orçamentaria '.$unidade_orcamentaria->unidade_orcamentaria_nome.', com ID #'.formatoId($unidade_orcamentaria->unidade_orcamentaria_id, 6).' com sucesso');

            $this->emit('alert', ['type' => 'success', 'title' => 'Registro adicionado com sucesso.', 'message' => 'Sucesso!']);

            $this->emit('closeModalCreateUnidadeOrcamentaria');
            $this->resetInputFields();

            $this->dispatchBrowserEvent('retorno', ['unidade_orcamentaria' => $unidade_orcamentaria]);
        }else{
            $this->emit('alert', ['type' => 'error', 'title' => 'Erro ao adicionar registro.', 'message' => 'Oooops!']);
        }
    }
}
