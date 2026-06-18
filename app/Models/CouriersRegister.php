<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouriersRegister extends Model
{
    protected $table = 'tbl_FO_couriersRegister';
     protected $primaryKey = 'couriersRegisterId';
     public $timestamps = false;


    protected $fillable = [
        "couriersRegisterId",
        "sender_name",
        "courier_company",
        "tracking_number",
        "received_date",
        "received_by",
        "delivered_to",
        "status",
        "remarks",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
        
    ];
}
