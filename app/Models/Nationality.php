<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nationality extends Model
{
    //
    protected $table = 'tbl_Nationality';
    protected $primaryKey = 'NationalityId';
        public $timestamps = false;


    protected $fillable = [
        "Nationality",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
