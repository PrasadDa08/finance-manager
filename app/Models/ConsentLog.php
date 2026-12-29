<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(
    [
        'user_id',
        'terms_version',
        'privacy_version',
        'action',
        'source',
        'ip',
        'user_agent',
        'accepted_at',
    ]
)]

class ConsentLog extends Model
{
    protected $casts = [
        'accepted_at' => 'datetime',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
