<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    //
    protected $table = 'tbl_Place';
    protected $primaryKey = 'PlaceId';
        public $timestamps = false;


    protected $fillable = [
        'Place',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser'
    

    
    ];
}
