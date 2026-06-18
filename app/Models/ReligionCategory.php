<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReligionCategory extends Model
{
    protected $table = 'tbl_ReligionCategory';
    protected $primaryKey = 'ReligionCategoryId';
        public $timestamps = false;


    protected $fillable = [
        "ReligionCategory",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
