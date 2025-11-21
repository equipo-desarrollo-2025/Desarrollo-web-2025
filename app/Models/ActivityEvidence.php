<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityEvidence extends Model
{
    protected $fillable = [
        'file_id',
        'file_name',
        'mime_type',
        'drive_url',
        'activity_id',
        'user_id'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
