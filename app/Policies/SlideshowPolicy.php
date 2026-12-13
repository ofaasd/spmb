<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Slideshow;
use Illuminate\Auth\Access\HandlesAuthorization;

class SlideshowPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Slideshow');
    }

    public function view(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('View:Slideshow');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Slideshow');
    }

    public function update(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('Update:Slideshow');
    }

    public function delete(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('Delete:Slideshow');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Slideshow');
    }

    public function restore(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('Restore:Slideshow');
    }

    public function forceDelete(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('ForceDelete:Slideshow');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Slideshow');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Slideshow');
    }

    public function replicate(AuthUser $authUser, Slideshow $slideshow): bool
    {
        return $authUser->can('Replicate:Slideshow');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Slideshow');
    }

}