<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SosialAssistanceRecipient extends Model
{
    use SoftDeletes, UUID;

    protected $fillable = [
        'social_assistance_id',
        'head_of_family_id',
        'amount',
        'reason',
        'bank',
        'account_number',
        'proof',
        'status'
    ];

    public function socialAssistance()
    {
        return $this->belongsTo(SosialAssistance::class);
    }

    public function headOfFamily()
    {
        return $this->belongsTo(HeadOfFamily::class);
    }

}
