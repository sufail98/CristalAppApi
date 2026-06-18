<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caste extends Model
{
    protected $table = 'tbl_Caste';
    protected $primaryKey = 'CasteId';
        public $timestamps = false;


    protected $fillable = [
        "Caste",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
