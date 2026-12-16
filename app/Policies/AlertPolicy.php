<?php

namespace App\Policies;

use App\Models\Alert;
use App\Models\User;

class AlertPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageAlerts($user);
    }

    public function view(User $user, Alert $alert): bool
    {
        return $this->canManageAlerts($user);
    }

    public function update(User $user, Alert $alert): bool
    {
        return $this->canManageAlerts($user);
    }

    private function canManageAlerts(User $user): bool
    {
        return in_array($user->role, ['coordenacao', 'administrador'], true);
    }
}
