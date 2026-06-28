<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $primaryKey = 'id_pet';

    protected $fillable = [
        'id_user',
        'name',
        'type',
        'breed',
        'gender',
        'birth_date',
        'weight',
        'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}