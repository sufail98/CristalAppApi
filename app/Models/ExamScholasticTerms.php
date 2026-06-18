<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamScholasticTerms extends Model
{
    protected $table = 'tbl_ExamScholasticTerms';
    protected $primaryKey = 'ExamScholasticTermId';
    public $timestamps = false;


    protected $fillable = [
        "ExamScholasticTermId",
        "ExamScholasticTermName",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
