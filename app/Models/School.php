<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $table = 'tbl_school';
    protected $primaryKey = 'schoolid';
    public $timestamps = false;

    protected $fillable = [
        'schoolName',
        'serialNo',
        'baseUrl',
        'dbName',
        'CreatedDate',
        'CreatedUser',
        'AppStoreVersion',
        'PlayStoreVersion'
    ];
}