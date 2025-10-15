<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SectorMaster extends Model
{
    use HasFactory;

    protected $table = 'sector_master';
    protected $primaryKey = 'iSectorId';
    public $timestamps = true;

    protected $fillable = [
        'sequence_no',
        'strSectorName',
        'strSlug',
        'strH1Tag',
        'strPhoto',
        'strIcon',
        'strDescription',
        'iStatus',
        'isDelete',
        'created_at',
        'updated_at',
    ];

    public function otherDetails()
    {
        return $this->hasMany(SubSectorDetail::class, 'iSectorId', 'iSectorId')->where('isDelete', 0);
    }
}
