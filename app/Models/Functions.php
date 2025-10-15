<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Functions extends Model
{
    use HasFactory;

    protected $table = 'functions';
    protected $primaryKey = 'functionId';

    protected $fillable = [
        'functionName',
        'iStatus',
        'isDelete',
    ];
}
