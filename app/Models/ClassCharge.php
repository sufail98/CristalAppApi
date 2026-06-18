<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassCharge extends Model
{
    protected $table = 'tbl_ClassCharge';
    protected $primaryKey = 'ClassChargeId';
    public $timestamps = false;

    protected $fillable = [
        'AccYear',
        'EmployeeId',
        'StandardId',
        'DivisionId',
        'Remark',
        'Status',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
