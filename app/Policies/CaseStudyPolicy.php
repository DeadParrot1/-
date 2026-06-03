<?php

namespace App\Policies;

use App\Models\CaseStudy;
use App\Models\User;

class CaseStudyPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, CaseStudy $case): bool
    {
        if (! $case->members_only) {
            return true;
        }

        return $user !== null;
    }
}
