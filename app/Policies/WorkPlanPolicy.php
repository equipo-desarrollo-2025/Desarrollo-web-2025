<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use App\Models\WorkPlan;


class WorkPlanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view all work_plans');
    }

    public function view(User $user, WorkPlan $workPlan)
    {
        return $user->id === $workPlan->user_id ||
            $user->hasPermissionTo('view all work_plans');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create work_plans');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WorkPlan $workPlan): bool
    {
        return $user->id === $workPlan->user_id ||
            $user->hasPermissionTo('edit work_plans');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WorkPlan $workPlan): bool
    {
        return $user->id === $workPlan->user_id ||
            $user->hasPermissionTo('delete work_plans');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WorkPlan $workPlan): bool
    {
        return $user->hasPermissionTo('publish work_plans');
    }

    public function publish(User $user, WorkPlan $workPlan)
    {
        return $user->hasPermissionTo('publish work_plans');
    }

    /**
     * Determina si el usuario puede aprobar un workplan
     */
    public function approve(User $user, WorkPlan $workPlan)
    {
        return $user->hasPermissionTo('approve work_plans');
    }

    /**
     * Determina si el usuario puede asignar workplans
     */
    public function assign(User $user)
    {
        return $user->hasPermissionTo('assign work_plans');
    }

    /**
     * Determina si el usuario puede ver el progreso
     */
    public function trackProgress(User $user, WorkPlan $workPlan)
    {
        return $user->hasPermissionTo('track work_plan_progress') ||
            $user->id === $workPlan->user_id ||
            $workPlan->assignedUsers->contains($user->id);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WorkPlan $workPlan): bool
    {
        return false;
    }
}
