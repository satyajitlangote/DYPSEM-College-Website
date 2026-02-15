<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMaster extends Model
{
    // tell Eloquent the exact table name
    protected $table = 'tblclassmaster';

    protected $primaryKey = 'ClassDetailID';
    public $timestamps = false;

    protected $fillable = [
        'ClassID',
        'DepartmentID',
        'ClassDiv',
        'YearLevel',
        'Shift',
        'RoomNumber',
        'ClassIntake',
        'ApprovedIntake',
        'ClassCo',
        'ClassCoCo',
        'ClassDesc',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
