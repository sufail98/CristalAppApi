<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $table = 'tbl_Division';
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