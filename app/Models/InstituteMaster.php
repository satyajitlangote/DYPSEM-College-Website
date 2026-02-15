<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteMaster extends Model
{
    // exact table name as in phpMyAdmin
    protected $table = 'tblinstitutemaster';   // note: all lowercase [file:175]

    protected $primaryKey = 'InstituteID';
    public $timestamps = false;

    protected $fillable = [
        'InstituteName',
        'AddressLine1',
        'AddressLine2',
        'AddressLine3',
        'City',
        'State',
        'Pincode',
        'Email',
        'Phone',
        'Website',
        'EstablishedYear',
        'Affiliation',
        'CopyrightDescription',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
