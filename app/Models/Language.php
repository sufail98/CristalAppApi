<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $table = 'tbl_Language';
    protected $primaryKey = 'LanguageId';
        public $timestamps = false;


    protected $fillable = [
        "Language",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
