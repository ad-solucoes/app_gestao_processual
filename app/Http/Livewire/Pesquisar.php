<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Pesquisar extends Component
{
    public function render()
    {
        return view('livewire.pesquisar');
    }

    public function pesquisar()
    {
        $this->emit('openModalPesquisar');
    }
}
