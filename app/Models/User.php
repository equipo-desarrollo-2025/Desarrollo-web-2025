<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;
    use HasRoles;
    use Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at', 
        'remember_token',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }


    // Relación con el responsable (1:1)
   

    public function workPlans1()
    {
        return $this->hasMany(WorkPlan::class, 'created_by', 'review_by' );
        // Un User tiene muchos WorkPlan a través de created_by
    }

    public function createdActivities()
    {
        return $this->hasManyThrough(
            Activity::class,
            WorkPlan::class,
            'created_by', // FK en work_plans (referencia a users)
            'work_plan_id', // FK en activities (referencia a work_plans)
            'id', // PK en users
            'id' // PK en work_plans
        );
    }

    public function workPlans()
    {
        // Especifica explícitamente la foreign key 'created_by'
        return $this->hasMany(WorkPlan::class, 'created_by');
    }

    public function count()
    {
        return $this->users()->count();
    }



    public function dependencies()
    {
        return $this->belongsToMany(Dependency::class, 'dependency_users')
            ->using(DependencyUser::class)
            ->withPivot('es_actual')
            ->withTimestamps();
    }
    // Método para notificar
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->whereNull('completed_at')
            ->where('status', '!=', 'completed');
    }

    // Método para notificar al creador
    public function notifyCreator($notification)
    {
        $this->creator->notify($notification);
    }

    // En app/Models/User.php
    public function activities()
    {
        return $this->hasMany(Activity::class, 'user_id');
    }
  


    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()->where('read', false);
    }
}