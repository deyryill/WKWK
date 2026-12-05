<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Confess extends Model
{
    protected $table = 'confess';
    protected $primaryKey = 'id_confess';

    protected $fillable = [
        'user_id',
        'topic',
        'title',
        'content',
        'edited',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function reactions()
    {
        return $this->hasMany(React::class, 'confession_id', 'id_confess');
    }
}