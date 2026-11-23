<?php

namespace App\Policies\V1;

use App\Models\Ticket;
use App\Models\User;
use App\Services\UserAbilitiesService;
use Illuminate\Auth\Access\Response;


class TicketPolicy
{

    public function before(User $user, string $ability): bool|null{
        if($user -> is_manager){
            return true;
        }
        return null;
    }


    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        if($user -> tokenCan(UserAbilitiesService::readOwnTicketAbility)){
            return $user -> id === $ticket -> user_id;
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if($user -> tokenCan(UserAbilitiesService::createOwnTicketAbility)){
            return $user -> id === request() -> input('data.attributes.user_id');
        }
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        if($user -> tokenCan(UserAbilitiesService::updateOwnTicketAbility)){
            return $user -> id === $ticket -> user_id;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        if($user -> tokenCan(UserAbilitiesService::destroyOwnTicketAbility)){
            return $user -> id === $ticket -> user_id;
        }
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        return false;
    }
}
