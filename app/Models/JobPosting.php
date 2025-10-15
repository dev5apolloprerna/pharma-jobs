<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    protected $table = 'job_posting';
    protected $primaryKey = 'job_id';

    protected $fillable = [
        'job_title',
        'strSlug',
        'location',
        'sector_id',
        'function_id',
        'salary_range',
        'job_description',
        'iStatus',
        'isDelete',
    ];

    // (Optional) relation if you like eager loading
    public function sector()
    {
        return $this->belongsTo(SectorMaster::class, 'sector_id', 'iSectorId');
    }
    public function function()
    {
        return $this->belongsTo(Functions::class, 'function_id', 'functionId');
    }
}
