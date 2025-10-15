<?php
// app/Models/Blog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSeeker extends Model
{
    protected $table = 'job_seekers';
    protected $primaryKey = 'id';
    public $timestamps = true; // uses created_at, updated_at

    protected $fillable = [
        'name',
        'email',
        'date_of_birth',
        'gender',
        'phone',
        'qualification',
        'total_experience_years',
        'current_location',
        'function',
        'current_company',
        'current_position',
        'current_ctc',
        'expected_ctc',
        'preferred_location',
        'previous_employer',
        'resume',
    ];
    
    public function functions()
    {
        return $this->belongsTo(Functions::class, 'function', 'functionId');
    }
}
