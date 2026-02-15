<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignationMaster extends Model
{
    // MUST match phpMyAdmin exactly
    protected $table = 'tbldesignationmaster';

    protected $primaryKey = 'DesignationID';
    public $timestamps = false;

    protected $fillable = [
        'DesignationName',
        'Description',
        'Level',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
