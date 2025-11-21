<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{

    protected $fillable = ['type', 'message', 'activity_id', 'read', 'user_id'];

    public function notifiable()
    {
        return $this->morphTo();
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    public function markAsRead()
    {
        $this->update(['read' => true]);
    }
}

