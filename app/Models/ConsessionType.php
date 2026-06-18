<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsessionType extends Model
{
    protected $table = 'tbl_ConsessionType';
    protected $primaryKey = 'ConsessionTypeId';
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ConsessionType',
        'Percentage',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
