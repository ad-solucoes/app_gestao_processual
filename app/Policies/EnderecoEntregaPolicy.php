<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\EnderecoEntrega;

class EnderecoEntregaPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, EnderecoEntrega $endereco_entrega)
    {
        return $user->orgao_id === $endereco_entrega->endereco_entrega_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\EnderecoEntrega $endereco_entrega
     * @return mixed
     */
    public function show(User $user, EnderecoEntrega $endereco_entrega)
    {
        return $user->orgao_id === $endereco_entrega->endereco_entrega_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, EnderecoEntrega $endereco_entrega)
    {
        return $user->orgao_id === $endereco_entrega->endereco_entrega_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\EnderecoEntrega $endereco_entrega
     * @return mixed
     */
    public function update(User $user, EnderecoEntrega $endereco_entrega)
    {
        return $user->orgao_id === $endereco_entrega->endereco_entrega_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\EnderecoEntrega $endereco_entrega
     * @return mixed
     */
    public function delete(User $user, EnderecoEntrega $endereco_entrega)
    {
        return $user->orgao_id === $endereco_entrega->endereco_entrega_orgao_id;
    }
}
