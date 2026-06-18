<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeMonth extends Model
{
    protected $table = 'tbl_FeeMonth';
    protected $primaryKey = 'FeeMonthId';
        public $timestamps = false;


    protected $fillable = [
        "FeeMonthId",
        "FeeMonth",
        "OrderNo",
        "BusMonth",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
