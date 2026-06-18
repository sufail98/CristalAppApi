<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MadrassaStandard extends Model
{
    protected $table = 'tbl_MadrassaStandard';
    protected $primaryKey = 'StandardId';
        public $timestamps = false;


    protected $fillable = [
        "Standard",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
