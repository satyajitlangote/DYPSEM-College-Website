<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    protected $table = 'tbl_registration';
    protected $primaryKey = 'RegisterID';
    public $timestamps = false;

    protected $fillable = [
        'RoleID',
        'FirstName',
        'MiddleName',
        'LastName',
        'DepartmentID',
        'DesignationID',
        'OfficialEmail1',
        'OfficialEmail2',
        'Cont1',
        'Cont2',
        'Gender',
        'DateOfBirth',
        'Address',
        'City',
        'State',
        'Pincode',
        'RegistrationDate',
        'Status',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
