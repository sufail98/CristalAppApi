<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamScholasticGradeEntry extends Model
{
    protected $table = 'tbl_ExamScholasticGradeEntry';
    protected $primaryKey = 'GradeEntryId';
    public $timestamps = false;


    protected $fillable = [
        "GradeEntryId",
        "AccYear",
        "ExamScholasticTermId",
        "ScholasticActivitiesId",
        "StandardId",
        "DivisionId",
        "Date",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
