<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamGradeSettings extends Model
{
    protected $table = 'tbl_ExamGradeSettings';
    protected $primaryKey = 'GradeSettingId';
        public $timestamps = false;


    protected $fillable = [
        "GradeSettingName",
        "Description",
        "GradePlanId",
        "GradePoint",
        "PercentageMin",
        "PercentageMax",
        "Result",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
