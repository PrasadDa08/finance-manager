<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('user_id', 'from_account_id', 'to_account_id', 'ammount', 'note', 'transfer_date')]

class Transfer extends Model
{
    protected $casts = [
        'amount' => 'decimal:2',
        'transfer_date' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function fromAccount(){
        return $this->belongsTo(Account::class, 'from_account_id');
    }

    public function toAccount(){
        return $this->belongsTo(Account::class, 'to_account_id');
    }
}
