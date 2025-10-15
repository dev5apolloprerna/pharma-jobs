<?php
// app/Models/Blog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployerInquiry extends Model
{
    protected $table = 'employee_inquiry';
    protected $primaryKey = 'emp_inquiry_id';
    public $timestamps = true; // uses created_at, updated_at

    protected $fillable = [
        'name',
        'company_name',
        'location',
        'email',
        'mobile',
        'remark',
        'isAgree',
        'iStatus',
        'isDelete',
        'created_at',
        'updated_at',
    ];
}
