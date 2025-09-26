<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Companie extends Model
{
    protected $table = 'companies';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'website',
        'logo',
        'description',
        'location',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
