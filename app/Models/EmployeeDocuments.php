<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDocuments extends Model
{
  protected $table = 'employeeDocument';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'employeeId',
        'document_name',
        'file',
        'branchId',
        'createdDate',
        'createdUser',
        'modifiedUser',
        'modifiedDate',
    ];

    protected $casts = [
        'createdDate' => 'datetime',
        'modifiedDate' => 'datetime',
    ];
}
