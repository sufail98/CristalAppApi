<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeCategory extends Model
{
    protected $table = 'tbl_EmployeeCategory';
    protected $primaryKey = 'EmployeeCategoryId';
    public $timestamps = false;

    protected $fillable = [
        'EmployeeCategory',
        'Narration',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
