<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkPlan extends Model
{
    /** @use HasFactory<\Database\Factories\WorkPlanFactory> */
    use HasFactory;
    protected $table = 'work_plans';

        protected $fillable = [
            'year',
            'status',
            'quarter',
            'is_finished',
            'created_by',
            'reviewed_by',
            'dependency_id',

        ];
        protected $casts = [
            'is_finished' => 'boolean',
        ];

        public function count()
        {
            return $this->users()->count();
        }

        public function Dependency()
        {
            return $this->belongsTo(Dependency::class, 'dependency_id');
        }


        public function activities()
        {
            return $this->hasMany(Activity::class, 'work_plan_id');
        }

        public function user()
        {
            return $this->belongsTo(User::class, 'created_by', 'id'); // Especifica la columna created_by
        }

       
        public function creator()
        {
            return $this->belongsTo(User::class, 'created_by');
        }
  
}

