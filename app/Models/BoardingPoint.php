<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardingPoint extends Model
{
    protected $table = 'tbl_BoardingPoint';
    protected $primaryKey = 'BoardingPointId';
        public $timestamps = false;


    protected $fillable = [
        "BoardingPointId",
        "OrdeNo",
        "PlaceId",
        "RouteId",
        "Fare",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
