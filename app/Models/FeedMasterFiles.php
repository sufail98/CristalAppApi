<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedMasterFiles extends Model
{
    protected $table = 'tbl_FeedMasterFiles';
    protected $primaryKey = 'FileId';
        public $timestamps = false;


    protected $fillable = [
        "feedId",
        "Image",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];

}
