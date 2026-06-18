<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryAuthor extends Model
{
    protected $table = 'tbl_LibraryAuthor';
    protected $primaryKey = 'AuthorId';
        public $timestamps = false;


    protected $fillable = [
        "AuthorId",
        "AuthorName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
