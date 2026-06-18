<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Religion extends Model
{
    protected $table = 'tbl_Religion';
    protected $primaryKey = 'ReligionId';
        public $timestamps = false;


    protected $fillable = [
        "Religion",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
