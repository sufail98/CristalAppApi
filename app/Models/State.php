<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    //
    protected $table = 'tbl_State';
    protected $primaryKey = 'StateId';
        public $timestamps = false;


    protected $fillable = [
        "State",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
