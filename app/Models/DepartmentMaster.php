<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'tbl_department';     // your table
    protected $primaryKey = 'DepartmentID';
    public $timestamps = false;

    protected $fillable = [
        'InstituteID',
        'DepartmentName',
        'DepartmentCode',
        'DepartmentHead',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
