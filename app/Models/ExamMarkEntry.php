<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMarkEntry extends Model
{
    protected $table = 'tbl_ExamMarkEntryMaster';
    protected $primaryKey = 'MarkEntryId';
    public $timestamps = false;
    protected $fillable = [
        'employeeId',
        'AccYear',
        'ExamTermId',
        'ExamTypeId',
        'StandardId',
        'DivisionId',
        'SubjectId',
        'GradePlanId',
        'MaxTE',
        'MaxCE',
        'ExamDate',
        'Status',
        'branchId',
        'CreatedDate',
        'CreatedUser'
    ];

    public function details()
    {
        return $this->hasMany(ExamMarkEntryDetail::class, 'MarkEntryId');
    }
}
