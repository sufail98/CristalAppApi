<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MadrassaDivision extends Model
{
    protected $table = 'tbl_MadrassaDivision';
    protected $primaryKey = 'DivisionId';
        public $timestamps = false;


    protected $fillable = [
        "Division",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
