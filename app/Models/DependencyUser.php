<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;;

class DependencyUser extends  Pivot
{

    protected $fillable = [
        'dependency_id',
        'user_id',
        'responsible',
        'es_actual',
        'fecha_asignacion'

    ];


    public function dependencies()
    {
        return $this->belongsToMany(Dependency::class, 'dependency_id', 'id');
            
    }
}
