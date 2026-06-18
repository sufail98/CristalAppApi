<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
         protected $table = 'tbl_Employee';
    protected $primaryKey = 'employeeId';
    public $timestamps = false;

    protected $fillable = [
        'employeeName',
        'designationId',
        'dob',
        'maritalStatus',
        'gender',
        'qualification',
        'address',
        'phoneNo',
        'mobileNo',
        'email',
        'joiningDate',
        'terminationDate',
        'active',
        'narration',
        'bloodGroup',
        'employeeCode',
        'voucherNo',
        'suffixPrefixId',
        'EmployeeCategoryId',
        'Guardian',
        'Relation',
        'Remark',
        'BankName',
        'BranchName',
        'AccountNo',
        'IFSCCode',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
        "Iqamanumber",
        "Iqamavalidity",
        "Passwordno",
        "Passwordvalidity",
        "qualifications"
    ];
}
