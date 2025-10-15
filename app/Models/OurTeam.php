<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OurTeam extends Model
{
    use HasFactory;

    protected $table = 'our_team';
    protected $primaryKey = 'id';
    protected $fillable = [
        'strName',
        'strDesignation',
        'strDescription',
        'strPhoto',
        'slug',
        'iStatus',
        'isDelete',
        'strIP'
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->strName . '-' . time());
            }
        });
    }
}
