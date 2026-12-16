<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;
use App\Support\AnnouncementAudience;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->hasKnownRole($user);
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $this->hasKnownRole($user) && AnnouncementAudience::canSee($user, $announcement);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['professor', 'coordenacao', 'direcao', 'secretaria', 'administrador'], true);
    }

    public function confirmRead(User $user, Announcement $announcement): bool
    {
        return $this->view($user, $announcement);
    }

    public function viewEngagement(User $user, Announcement $announcement): bool
    {
        return in_array($user->role, ['direcao', 'coordenacao', 'gestao', 'administrador'], true)
            && $this->view($user, $announcement);
    }

    private function hasKnownRole(User $user): bool
    {
        return in_array(
            $user->role,
            ['professor', 'coordenacao', 'direcao', 'secretaria', 'gestao', 'administrador', 'responsavel', 'aluno'],
            true,
        );
    }
}
