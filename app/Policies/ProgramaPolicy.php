<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\Programa;

class ProgramaPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, Programa $programa)
    {
        return $user->orgao_id === $programa->programa_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Programa $programa
     * @return mixed
     */
    public function show(User $user, Programa $programa)
    {
        return $user->orgao_id === $programa->programa_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, Programa $programa)
    {
        return $user->orgao_id === $programa->programa_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Programa $programa
     * @return mixed
     */
    public function update(User $user, Programa $programa)
    {
        return $user->orgao_id === $programa->programa_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Programa $programa
     * @return mixed
     */
    public function delete(User $user, Programa $programa)
    {
        return $user->orgao_id === $programa->programa_orgao_id;
    }
}
