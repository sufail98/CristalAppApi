<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBooks extends Model
{
    protected $table = 'tbl_LibraryBooks';
    protected $primaryKey = 'BookId';
        public $timestamps = false;


    protected $fillable = [
        "BookId",
        "BookCode",
        "BookTitle",
        "AuthorId",
        "JointAuthors",
        "LanguageId",
        "CategoryId",
        "PurchaseRate",
        "ISBN",
        "Volume",
        "Edition",
        "ClassNo",
        "PublisherId",
        "CD",
        "PublishingYear",
        "Reference",
        "NoofCopies",
        "RackPositiion",
        "Remarks",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
