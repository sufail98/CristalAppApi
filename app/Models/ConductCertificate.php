<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class ConductCertificate extends Model
{
     protected $table = 'tbl_ConductCertificate';
    protected $primaryKey = 'CertificateId';
        public $timestamps = false;


    protected $fillable = [
        "CertificateId",
        "AccYear",
        "Admno",
        "IssueDate",
        "ConductDetails",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
