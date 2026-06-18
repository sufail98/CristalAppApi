<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccYear extends Model
{
    protected $table = 'tbl_AccYear';
    protected $primaryKey = 'AccYearId';
        public $timestamps = false;


    protected $fillable = [
        "AccYear",
        "fromDate",
        "toDate",
        "status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
