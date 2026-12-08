<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(
    key: 'user_id',
    incrementing: false,
    timestamps: false
)]
#[Fillable([
    'name', 
    'lastname', 
    'birthdate'
])]

class UserProfile extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
