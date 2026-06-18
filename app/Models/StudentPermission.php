<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPermission extends Model
{
    protected $table = 'tbl_studentpermission';
    protected $primaryKey = 'studentpermisionid';
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'accyear',
        'admno',
        'permissiontype',
        'permissiondate',
        'permissiontime',
        'issuedtime',
        'reason',
        'collectedby',
        'relation',
        'idproof',
        'mobileno',
        'permissionbystaffid',
        'narration',
        'branchid',
        'createddate',
        'createduser',
        'modifeddate',
        'modifeduser'
    ];
}