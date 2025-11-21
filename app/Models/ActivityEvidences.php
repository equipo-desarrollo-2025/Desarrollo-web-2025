<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityEvidences extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityEvidencesFactory> */
    use HasFactory;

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
