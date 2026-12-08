<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'code', 'created_at'])]

class UserVerificationToken extends Model
{
    const UPDATED_AT = null;
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
