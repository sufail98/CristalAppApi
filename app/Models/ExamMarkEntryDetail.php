<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMarkEntryDetail extends Model
{
    protected $table = 'tbl_ExamMarkEntrySplit';
    protected $primaryKey = 'MarkEntrySplitId';
    public $timestamps = false;

    protected $fillable = [
        'MarkEntryId',
        'Admno',
        'TE',
        'CE',
        'GRADE',
        'Absent',
        'Status',
        'Narration',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifedUser',
        'ModifedDate'
    ];

    public function master()
    {
        return $this->belongsTo(ExamMarkEntry::class, 'MarkEntryId');
    }
}