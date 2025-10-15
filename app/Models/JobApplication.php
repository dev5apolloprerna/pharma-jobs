<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'job_applications';

    protected $fillable = [
        'job_posting_id',
        'first_name','last_name','date_of_birth','email','phone','state','city','education',
        'experience_years','current_ctc','expected_ctc','last_company_name','last_designation',
        'function','sector','bio','resume','iStatus','isDelete','strIp'
    ];
    
    public function sector()
    {
        return $this->belongsTo(SectorMaster::class, 'sector', 'iSectorId');
    }
    public function functions()
    {
        return $this->belongsTo(Functions::class, 'function', 'functionId');
    }
}
