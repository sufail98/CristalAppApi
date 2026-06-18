<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBookReturnStaff extends Model
{
    protected $table = 'tbl_LibraryBookReturnStaff';
    protected $primaryKey = 'BookReturnId';
        public $timestamps = false;


    protected $fillable = [
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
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
