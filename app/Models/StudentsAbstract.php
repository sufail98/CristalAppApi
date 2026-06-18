<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentsAbstract extends Model
{
     protected $table = 'tbl_StudentsAbstract';
    protected $primaryKey = 'CertificateId';
        public $timestamps = false;


    protected $fillable = [
        "CertificateId",
        "AccYear",
        "Admno",
        "IssueDate",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
