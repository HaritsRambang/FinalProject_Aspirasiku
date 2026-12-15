<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    public function view(User $u, Complaint $c): bool
    {
        return $u->role === 'admin' || $u->id === $c->user_id;
    }

    public function update(User $u, Complaint $c): bool
    {
        return $u->role === 'user' && $u->id === $c->user_id;
    }
}
