<?php
// app/Models/SubSectorDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubSectorDetail extends Model
{
    protected $table = 'sub_sector_detail';
    protected $primaryKey = 'iSubSectorId';
    public $timestamps = true;

    protected $fillable = [
        'iSectorId',
        'strTitle',
        'strPhoto',
        'strDescription',
        'iStatus',
        'isDelete',
    ];

    public function sector()
    {
        return $this->belongsTo(SectorMaster::class, 'iSectorId', 'iSectorId');
    }
}
