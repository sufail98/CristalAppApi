<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarCategory extends Model
{
    protected $table = 'tbl_CalendarCategory';
    protected $primaryKey = 'categoryId';
        public $timestamps = false;


    protected $fillable = [
        "categoryId",
        "categoryName",
        "colorCode",
        "icon",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
