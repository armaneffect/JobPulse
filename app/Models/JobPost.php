<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = [
        'companie_id',
        'title',
        'description',
        'location',
        'min_salary',
        'max_salary',
        'type',
        'last_date',
    ];

    public function companie()
    {
        return $this->belongsTo(Companie::class);
    }

    public function getLocationNameAttribute()
    {
        return match ($this->location) {
            'dh' => 'Dhaka',
            'ct' => 'Chittagong',
            'kh' => 'Khulna',
            'rs' => 'Rajshahi',
            'br' => 'Barisal',
            'ra' => 'Rangpur',
            'sy' => 'Sylhet',
            'my' => 'Mymensingh',
            'ot' => 'Other',
            default => 'Not Specified',
        };
    }

    public function requireds()
    {
        return $this->hasMany(Required::class);
    }
}
