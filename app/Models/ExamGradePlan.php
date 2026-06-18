<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamGradePlan extends Model
{
    protected $table = 'tbl_ExamGradePlan';
    protected $primaryKey = 'GradePlanId';
    public $timestamps = false;

    protected $fillable = [
        'GradePlanId',
        'GradePlanName',
        'Status',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
