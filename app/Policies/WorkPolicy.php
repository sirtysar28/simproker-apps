<?php

namespace App\Policies;

use App\Enums\WorkStatus;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkFile;

class WorkPolicy
{
    private function isAdmin(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin']);
    }

    private function isPicOf(User $user, Work $work): bool
    {
        return $work->pic_user_id === $user->id;
    }

    public function viewAny(User $user): bool
    {
        return true; // semua role dapat melihat (PIC otomatis difilter ke miliknya)
    }

    public function view(User $user, Work $work): bool
    {
        return $this->isAdmin($user)
            || $user->hasRole('viewer')
            || $this->isPicOf($user, $work)
            || $work->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    public function update(User $user, Work $work): bool
    {
        return $this->isAdmin($user);
    }

    public function delete(User $user, Work $work): bool
    {
        return $user->hasRole('super_admin');
    }

    public function assign(User $user, Work $work): bool
    {
        return $this->isAdmin($user);
    }

    public function updateProgress(User $user, Work $work): bool
    {
        return $this->isAdmin($user) || $this->isPicOf($user, $work);
    }

    public function uploadFile(User $user, Work $work): bool
    {
        return $this->isAdmin($user) || $this->isPicOf($user, $work);
    }

    public function deleteFile(User $user, Work $work, WorkFile $file): bool
    {
        return $user->hasRole('super_admin') || $file->user_id === $user->id || $this->isAdmin($user);
    }

    public function verify(User $user, Work $work): bool
    {
        return $this->isAdmin($user);
    }

    public function export(User $user): bool
    {
        return true;
    }
}
