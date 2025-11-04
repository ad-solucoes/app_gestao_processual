<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\FonteRecurso;

class FonteRecursoPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, FonteRecurso $fonte_recurso)
    {
        return $user->orgao_id === $fonte_recurso->fonte_recurso_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\FonteRecurso $fonte_recurso
     * @return mixed
     */
    public function show(User $user, FonteRecurso $fonte_recurso)
    {
        return $user->orgao_id === $fonte_recurso->fonte_recurso_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, FonteRecurso $fonte_recurso)
    {
        return $user->orgao_id === $fonte_recurso->fonte_recurso_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\FonteRecurso $fonte_recurso
     * @return mixed
     */
    public function update(User $user, FonteRecurso $fonte_recurso)
    {
        return $user->orgao_id === $fonte_recurso->fonte_recurso_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\FonteRecurso $fonte_recurso
     * @return mixed
     */
    public function delete(User $user, FonteRecurso $fonte_recurso)
    {
        return $user->orgao_id === $fonte_recurso->fonte_recurso_orgao_id;
    }
}
