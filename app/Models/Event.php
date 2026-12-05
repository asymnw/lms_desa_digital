<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UUID;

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

