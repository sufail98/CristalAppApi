<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamScholasticActivities extends Model
{
    protected $table = 'tbl_ExamScholasticActivities';
    protected $primaryKey = 'ScholasticActivitiesId';
    public $timestamps = false;


    protected $fillable = [
        "ScholasticActivitiesId",
        "OrderNo",
        "ScholasticActivities",
        "Part",
        "Weightage",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
