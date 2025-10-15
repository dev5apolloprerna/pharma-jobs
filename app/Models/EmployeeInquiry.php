<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeInquiry extends Model
{
    protected $table = 'employee_inquiry';
    protected $primaryKey = 'emp_inquiry_id';
    public $incrementing = true;     // set to false if your column is NOT auto_increment
    protected $keyType = 'int';
    public $timestamps = false;      // table has datetime columns but not managed by Eloquent

    protected $fillable = [
        'name','company_name','location','email','mobile','remark',
        'isAgree','iStatus','isDelete','created_at','updated_at'
    ];
}
