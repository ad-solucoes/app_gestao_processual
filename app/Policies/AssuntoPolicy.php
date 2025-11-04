<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

use App\Models\Assunto;

class AssuntoPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function viewAny(User $user, Assunto $assunto)
    {
        return $user->orgao_id === $assunto->assunto_orgao_id;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Assunto $assunto
     * @return mixed
     */
    public function show(User $user, Assunto $assunto)
    {
        return $user->orgao_id === $assunto->assunto_orgao_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user, Assunto $assunto)
    {
        return $user->orgao_id === $assunto->assunto_orgao_id;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Assunto $assunto
     * @return mixed
     */
    public function update(User $user, Assunto $assunto)
    {
        return $user->orgao_id === $assunto->assunto_orgao_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Models\Assunto $assunto
     * @return mixed
     */
    public function delete(User $user, Assunto $assunto)
    {
        return $user->orgao_id === $assunto->assunto_orgao_id;
    }
}
