<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeeRemainder extends Model
{
    protected $table = 'tbl_studentfeeremainder';
    protected $primaryKey = 'studentfeeremainderid';
    public $timestamps = false;

    protected $fillable = [
        'accyear',
        'admno',
        'reminderhead',
        'notes',
        'status',
        'branchid',
        'createddate',
        'createduser',
        'modifeddate',
        'modifeduser'
    ];
}