<?php
namespace App\Services;

use App\Models\User;

final class UserAbilitiesService {
    const createTicketAbility = "ticket:create"; 
    const updateTicketAbility = "ticket:update"; 
    const destroyTicketAbility = "ticket:destroy"; 
    const readTicketAbility = "ticket:read";

    const createOwnTicketAbility = "ticket:Own:create"; 
    const updateOwnTicketAbility = "ticket:Own:update"; 
    const destroyOwnTicketAbility = "ticket:Own:destroy"; 
    const readOwnTicketAbility = "ticket:Own:read";
    
    const createUserAbility = "user:create"; 
    const updateUserAbility = "user:update"; 
    const destroyUserAbility = "user:destroy"; 
    const readUserAbility = "user:read";

    const createOwnUserAbility = "user:Own:create"; 
    const updateOwnUserAbility = "user:Own:update"; 
    const destroyOwnUserAbility = "user:Own:destroy";
    const readOwnUserAbility = "user:Own:read";



    public static function getAbilities(User $user){
        if($user -> is_manager){
            return [
                self::updateTicketAbility,
                self::createTicketAbility,
                self::destroyTicketAbility,
                self::readTicketAbility,
                self::createUserAbility,
                self::updateUserAbility,
                self::destroyUserAbility,
                self::readUserAbility,
            ];
        }else{
            return [
                self::updateOwnTicketAbility,
                self::createOwnTicketAbility,
                self::destroyOwnTicketAbility,
                self::readOwnTicketAbility,
                self::createOwnUserAbility,
                self::updateOwnUserAbility,
                self::destroyOwnUserAbility,
                self::readOwnUserAbility,
            ];
        }
    }
}