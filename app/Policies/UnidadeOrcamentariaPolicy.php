<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\UnidadeOrcamentaria;

class UnidadeOrcamentariaPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        return $user->orgao_id === $unidade_orcamentaria->unidade_orcamentaria_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\UnidadeOrcamentaria $unidade_orcamentaria
     * @return mixed
     */
    public function show(User $user, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        return $user->orgao_id === $unidade_orcamentaria->unidade_orcamentaria_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        return $user->orgao_id === $unidade_orcamentaria->unidade_orcamentaria_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\UnidadeOrcamentaria $unidade_orcamentaria
     * @return mixed
     */
    public function update(User $user, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        return $user->orgao_id === $unidade_orcamentaria->unidade_orcamentaria_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\UnidadeOrcamentaria $unidade_orcamentaria
     * @return mixed
     */
    public function delete(User $user, UnidadeOrcamentaria $unidade_orcamentaria)
    {
        return $user->orgao_id === $unidade_orcamentaria->unidade_orcamentaria_orgao_id;
    }
}
