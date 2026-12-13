<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RegistrationStep;
use Illuminate\Auth\Access\HandlesAuthorization;

class RegistrationStepPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RegistrationStep');
    }

    public function view(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('View:RegistrationStep');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RegistrationStep');
    }

    public function update(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('Update:RegistrationStep');
    }

    public function delete(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('Delete:RegistrationStep');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RegistrationStep');
    }

    public function restore(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('Restore:RegistrationStep');
    }

    public function forceDelete(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('ForceDelete:RegistrationStep');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RegistrationStep');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RegistrationStep');
    }

    public function replicate(AuthUser $authUser, RegistrationStep $registrationStep): bool
    {
        return $authUser->can('Replicate:RegistrationStep');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RegistrationStep');
    }

}