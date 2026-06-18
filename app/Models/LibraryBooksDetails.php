<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBooksDetails extends Model
{
    protected $table = 'tbl_LibraryBooksDetails';
    protected $primaryKey = 'BookDetailsId';
        public $timestamps = false;


    protected $fillable = [
        "BookDetailsId",
        "BookNo",
        "BookId",
        "IssuedStatus",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
