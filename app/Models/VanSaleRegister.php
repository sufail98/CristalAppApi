<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VanSaleRegister extends Model
{
    protected $table = 'tbl_VanSaleRegistration';
    protected $primaryKey = 'DeviceId';
    public $timestamps = false;

    protected $fillable = [
        'DeviceId',
        'Status',
        'Date',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
