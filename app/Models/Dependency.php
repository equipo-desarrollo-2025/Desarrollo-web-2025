<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dependency extends Model
{
    /** @use HasFactory<\Database\Factories\DependencyFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];



    public function users()
    {
        return $this->belongsToMany(User::class, 'dependency_users')
            ->using(DependencyUser::class)
            ->withPivot('es_actual')
            ->withTimestamps();
    } 
    public function workPlans()
    {
        return $this->hasMany(WorkPlan::class);
    }



   /* public function workPlans() // Cambiado a minúscula camelCase para seguir convenciones
    {
        return $this->hasMany(WorkPlan::class);
    }*/

    // Relación para obtener actividades a través de workPlans
    public function activities()
    {
        return $this->hasManyThrough(
            Activity::class,
            WorkPlan::class,
            'dependency_id', // FK en work_plans
            'work_plan_id',   // FK en activities
            'id',            // PK en dependencies
            'id'             // PK en work_plans
        );
    }

    // Accesor para contar usuarios
    public function getUserCountAttribute()
    {
        return $this->users()->count();
    }
}


