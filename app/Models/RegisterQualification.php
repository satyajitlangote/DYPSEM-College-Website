<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegQualification extends Model
{
    // exact table name from data dictionary
    protected $table = 'tbl_regqualification';   // [file:170]

    // primary key column
    protected $primaryKey = 'QualDetailID';          // [file:170]

    public $timestamps = false;                      // table has manual Created/Modified dates

    protected $fillable = [
        'DepartmentID',
        'RegisterID',
        'QualType',
        'BoardUniversity',
        'PassingYear',
        'Grade',
        'UniversityName',
        'SectionNumber',
        'DisplayStat',
        'DispSeqNo',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
