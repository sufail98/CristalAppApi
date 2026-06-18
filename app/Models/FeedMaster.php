<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedMaster extends Model
{
        protected $table = 'tbl_FeedMaster';
    protected $primaryKey = 'feedId';
        public $timestamps = false;


    protected $fillable = [
        "feedText",
        "feedTarget",
        "StandardId",
        "userId",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
