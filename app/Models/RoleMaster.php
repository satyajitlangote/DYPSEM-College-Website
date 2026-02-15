<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'tbl_role';
    protected $primaryKey = 'RoleID';
    public $timestamps = false;

    protected $fillable = [
        'RoleName',
        'RoleDescription',
        'CreatedByUser',
        'CreatedByDate',
        'CreatedByMac',
        'ModifiedByUser',
        'ModifiedByDate',
        'ModifiedByMac',
    ];
}
