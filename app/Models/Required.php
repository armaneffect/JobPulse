<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Required extends Model
{
    protected $fillable = [
        'job_post_id',
        'name',
    ];

    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }
}
