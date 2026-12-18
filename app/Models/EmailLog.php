<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('user_id', 'type', 'reference_type', 'reference_id', 'period', 'sent_at')]

class EmailLog extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
