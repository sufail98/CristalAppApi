<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBookIssueStudents extends Model
{
     protected $table = 'tbl_LibraryBookIssueStudents';
    protected $primaryKey = 'BookIssueId';
        public $timestamps = false;


    protected $fillable = [
        "BookIssueId",
        "IssueNo",
        "AccYear",
        "IssueDate",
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
