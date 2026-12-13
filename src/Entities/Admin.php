<?php

namespace App\Entities;

class Admin extends User
{
    public function getRole(): string
    {
        return "Administrateur";
    }

    public function getDatabaseRole(): string
    {
        return "admin";
    }
}
