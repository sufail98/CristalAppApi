<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCertificateRecord extends Model
{
    protected $table = 'tbl_studentcertificaterecord';
    protected $primaryKey = 'certificaterecordid';
    public $timestamps = false;

    protected $fillable = [
        'admissionno',
        'status',
        'branchid',
        'createddate',
        'createduser',
        'modifeddate',
        'modifeduser'
    ];
}