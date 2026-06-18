<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentStatus extends Model
{
    protected $table = 'tbl_CurrentStatus';
    protected $primaryKey = 'CSId';
    public $timestamps = false;


    protected $fillable = [
        "AccYear",
        "Admno",
        "StandardId",
        "DivisionId",
        "UpdateStatus",
        "UpdateDate",
        "AdmissionStatus",
        "ActiveStatus",
        "ConsessionTypeId",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];

    public function admNo()
    {
        return $this->belongsTo(StudentAdmission::class, 'Admno', 'Admno');
    }
    public function division()
    {
        return $this->belongsTo(Division::class, 'DivisionId', 'DivisionId');
    }
    public function Standard()
    {
        return $this->belongsTo(Standard::class, 'StandardId', 'StandardId');
    }
}