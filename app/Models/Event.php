<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use SoftDeletes, UUID;

    protected $fillable = [
        'thumbnail',
        'name',
        'description',
        'price',
        'date',
        'time',
        'is_active'
    ];

    public function eventParticipants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function headOfFamily()
    {
        return $this->belongsTo(HeadOfFamily::class, 'event_participants', 'event_id', 'head_of_family_id');
    }
}

