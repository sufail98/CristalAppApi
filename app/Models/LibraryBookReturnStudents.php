<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBookReturnStudents extends Model
{
    protected $table = 'tbl_LibraryBookReturnStudents';
    protected $primaryKey = 'BookReturnId';
        public $timestamps = false;


    protected $fillable = [
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
        "ReturnDate",
        "BookDetailsId",
        "Admno",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
