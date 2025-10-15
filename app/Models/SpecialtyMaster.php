<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpecialtyMaster extends Model
{
    use HasFactory;

    protected $table = 'specialty_master';
    protected $primaryKey = 'iSpecialtyId';
    public $timestamps = true;

    protected $fillable = [
        'strSpecialtyName',
        'strSlug',
        'strH1Tag',
        'strPhoto',
        'strDescription',
        'iStatus',
        'isDelete',
        'created_at',
        'updated_at',
    ];

    public function otherDetails()
    {
        return $this->hasMany(SubSpecialityDetail::class, 'iSpecialtyId', 'iSpecialtyId')->where('isDelete', 0);
    }

}

