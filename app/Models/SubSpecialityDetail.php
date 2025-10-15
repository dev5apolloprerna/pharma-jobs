<?php
// app/Models/SubSpecialityDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubSpecialityDetail extends Model
{
    protected $table = 'sub_speciality_detail';
    protected $primaryKey = 'iOtherDetailId';
    public $timestamps = true;

    protected $fillable = [
        'iSpecialtyId',
        'strTitle',
        'strSlug',
        'strPhoto',
        'strDescription',
        'iStatus',
        'isDelete',
    ];

    public function specialty()
    {
        return $this->belongsTo(SpecialtyMaster::class, 'iSpecialtyId', 'iSpecialtyId');
    }
}
