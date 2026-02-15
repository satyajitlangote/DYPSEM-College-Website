<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegDepartment extends Model
{
    // EXACT table name from your database
    protected $table = 'tbl_regdepartments';      // not reg_depts

    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'DepartmentID',
        'DesignationID',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
