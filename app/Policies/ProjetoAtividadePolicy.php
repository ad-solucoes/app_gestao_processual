<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\ProjetoAtividade;

class ProjetoAtividadePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, ProjetoAtividade $projeto_atividade)
    {
        return $user->orgao_id === $projeto_atividade->projeto_atividade_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\ProjetoAtividade $projeto_atividade
     * @return mixed
     */
    public function show(User $user, ProjetoAtividade $projeto_atividade)
    {
        return $user->orgao_id === $projeto_atividade->projeto_atividade_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, ProjetoAtividade $projeto_atividade)
    {
        return $user->orgao_id === $projeto_atividade->projeto_atividade_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\ProjetoAtividade $projeto_atividade
     * @return mixed
     */
    public function update(User $user, ProjetoAtividade $projeto_atividade)
    {
        return $user->orgao_id === $projeto_atividade->projeto_atividade_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\ProjetoAtividade $projeto_atividade
     * @return mixed
     */
    public function delete(User $user, ProjetoAtividade $projeto_atividade)
    {
        return $user->orgao_id === $projeto_atividade->projeto_atividade_orgao_id;
    }
}
