<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    //
    protected $table = 'tbl_Section';
    protected $primaryKey = 'SectionId';
        public $timestamps = false;


    protected $fillable = [
        'Section',
        'Prefix',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser'
    

    
    ];
}
