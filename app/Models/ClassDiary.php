<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassDiary extends Model
{
    protected $table = 'tbl_ClassDiary';
	protected $primaryKey = 'diaryId';
    public $timestamps = false;

	protected $fillable = [
        'AccYear',
        'StandardId',
        'DivisionId',
        'SubjectId',
        'EmployeeId',
        'diaryType',
        'diaryTitle',
        'Description',
        'diaryDate',
        'dueDate',
        'isActive',
        'isFavourite',
        'branchId',
        'CreatedDate',
        'CreatedUser',
        'ModifiedDate',
        'ModifiedUser',
        'files',
    ];
}
