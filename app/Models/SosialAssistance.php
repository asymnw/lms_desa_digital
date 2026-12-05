<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UUID;

class SosialAssistance extends Model
{
    use SoftDeletes, UUID;

    protected $fillable = [
    'thumbnail',
    'name',
    'category',
    'amount',
    'provider',
    'description',
    'is_available'
    ];

    public function recipients()
    {
        return $this->hasMany(SosialAssistanceRecipient::class);
    }
}
