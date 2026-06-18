<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
        protected $table = 'tbl_Material';
    protected $primaryKey = 'materialId';
        public $timestamps = false;


    protected $fillable = [
        "StaffId",
        "AccYear",
        "StandardId",
        "DivisionId",
        "SubjectId",
        "Material",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser',
        "documentName",
        "notes",
        "link",
        "favorite"
    ];
}
