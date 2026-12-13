<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RegistrationWave;
use Illuminate\Auth\Access\HandlesAuthorization;

class RegistrationWavePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RegistrationWave');
    }

    public function view(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('View:RegistrationWave');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RegistrationWave');
    }

    public function update(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('Update:RegistrationWave');
    }

    public function delete(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('Delete:RegistrationWave');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RegistrationWave');
    }

    public function restore(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('Restore:RegistrationWave');
    }

    public function forceDelete(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('ForceDelete:RegistrationWave');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RegistrationWave');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RegistrationWave');
    }

    public function replicate(AuthUser $authUser, RegistrationWave $registrationWave): bool
    {
        return $authUser->can('Replicate:RegistrationWave');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RegistrationWave');
    }

}