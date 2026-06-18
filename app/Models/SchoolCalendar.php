<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolCalendar extends Model
{
    protected $table = 'tbl_SchoolCalendar';
    protected $primaryKey = 'eventId';
        public $timestamps = false;


    protected $fillable = [
        "eventId",
        "AccYear",
        "CategoryId",
        "eventDate",
        "eventTitle",
        "eventDescription",
        "image",
        "StandardIds",
        "isHoliday",
        "isNotificationSent",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    ];
}
