<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassChargeDetails extends Model
{
    protected $table = 'tbl_ClassChargeDetails';
    protected $primaryKey = 'ClassChargeDetailsId';
    public $timestamps = false;

    protected $fillable = [
        'ClassChargeId',
        'StandardId',
        'DivisionId',
        'SubjectId',
        'Status',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
