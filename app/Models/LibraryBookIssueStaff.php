<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBookIssueStaff extends Model
{
    protected $table = 'tbl_LibraryBookIssueStaff';
    protected $primaryKey = 'BookIssueId';
        public $timestamps = false;


    protected $fillable = [
        "BookIssueId",
        "IssueNo",
        "IssueDate",
        "ReturnDate",
        "BookDetailsId",
        "EmployeeId",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
