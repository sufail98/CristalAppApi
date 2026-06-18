<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $table = 'tbl_Post';
    protected $primaryKey = 'PostId';
        public $timestamps = false;


    protected $fillable = [
        "Post",
        "PinCode",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    

    
    ];
}
