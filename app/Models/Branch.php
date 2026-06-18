<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'tbl_Branch';
    protected $primaryKey = 'branchId';
    public $timestamps = false;

    protected $fillable = [
        'currencyId',
        'branchName',
        'place',
        'post_Pin',
        'District',
        'State',
        'Phone1',
        'Phone2',
        'Mobile',
        'Email',
        'Website',
        'Sector',
        'BoardDist',
        'MinWorkDays',
        'WSun',
        'WMon',
        'WTue',
        'WWed',
        'WThur',
        'WFri',
        'WSat',
        'BranchHead',
        'TaxNo',
        'panNo',
        'logo',
        'startDate',
        'mainBranch',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
    ];
}
