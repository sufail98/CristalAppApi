<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamTerm extends Model
{
        protected $table = 'tbl_ExamTerm';
    protected $primaryKey = 'ExamTermId';
        public $timestamps = false;


    protected $fillable = [
        "ExamTermName",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
