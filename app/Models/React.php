<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class React extends Model
{
    protected $table = 'react';
    protected $primaryKey = 'id_react';

    const UPDATED_AT = null;

    protected $fillable = [
        'confession_id',
        'user_id',
        'reaction_type',
    ];

    public function confess()
    {
        return $this->belongsTo(Confess::class, 'confession_id', 'id_confess');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}