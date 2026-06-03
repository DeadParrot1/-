<?php

namespace App\Policies;

use App\Models\Trainer;
use App\Models\User;

class TrainerPolicy
{
    public function view(?User $user, Trainer $trainer): bool
    {
        return $user !== null;
    }
}
