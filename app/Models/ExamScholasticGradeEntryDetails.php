<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamScholasticGradeEntryDetails extends Model
{
    protected $table = 'tbl_ExamScholasticGradeEntryDetails';
    protected $primaryKey = 'GradeEntrySplitId';
    public $timestamps = false;


    protected $fillable = [
        "GradeEntrySplitId",
        "GradeEntryId",
        "Admno",
        "Grade",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
