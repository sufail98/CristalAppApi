<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamType extends Model
{
    protected $table = 'tbl_ExamType';
    protected $primaryKey = 'ExamTypeId';
        public $timestamps = false;


    protected $fillable = [
        "OrderNo",
        "ExamTypeName",
        "Weightage",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
