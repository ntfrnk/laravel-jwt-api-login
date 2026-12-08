<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(
    timestamps: false
)]
#[Fillable([
    'user_id', 
    'last_login'
])]

class UserSession extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
