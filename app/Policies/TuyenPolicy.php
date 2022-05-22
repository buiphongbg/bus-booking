<?php

namespace App\Policies;

use App\Models\Tuyen;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TuyenPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Tuyen  $tuyen
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Tuyen $tuyen)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Tuyen  $tuyen
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Tuyen $tuyen)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Tuyen  $tuyen
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Tuyen $tuyen)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Tuyen  $tuyen
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Tuyen $tuyen)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Tuyen  $tuyen
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Tuyen $tuyen)
    {
        //
    }
}
