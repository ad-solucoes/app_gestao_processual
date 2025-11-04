<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class Notificacoes extends Component
{
    public $notificacoes = [];

    public function render()
    {
        $this->atualizando();
        return view('livewire.notificacoes');
    }

    public function atualizando()
    {
        $usuario = User::where('id', Auth::user()->id)->first();
        $this->notificacoes = $usuario->unreadNotifications;
    }

    public function marcarLido($id)
    {
        $notificacao = \DB::table('notifications')->where('id', $id)->first();
        $data = json_decode($notificacao->data);
        
        $usuario = Auth::user()
            ->unreadNotifications
            ->when($id, function($query) use($id) {
                return $query->where('id', $id);
            })
            ->markAsRead();

        if(isset($data->url) and $data->url != '' and Auth::user()->hasPermissionTo('Exibir Processo')){
            return redirect($data->url);
        }   
    }
}
