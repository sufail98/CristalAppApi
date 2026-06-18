<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryCategory extends Model
{
    protected $table = 'tbl_LibraryCategory';
    protected $primaryKey = 'CategoryId';
        public $timestamps = false;


    protected $fillable = [
        "CategoryId",
        "CategoryName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
