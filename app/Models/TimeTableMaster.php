<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeTableMaster extends Model
{
    protected $table = 'tbl_TimeTableMaster';
    protected $primaryKey = 'timeTableMasterId';
        public $timestamps = false;


    protected $fillable = [
        "AccYear",
        "StandardId",
        "DivisionId",
        "userId",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
