<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
     protected $table = 'tbl_Subject';
    protected $primaryKey = 'SubjectId';
        public $timestamps = false;


    protected $fillable = [
        "SubjectName",
        "ShortName",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
