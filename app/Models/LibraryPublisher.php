<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryPublisher extends Model
{
    protected $table = 'tbl_LibraryPublisher';
    protected $primaryKey = 'PublisherId';
        public $timestamps = false;


    protected $fillable = [
        "PublisherId",
        "PublisherName",
        "Address",
        "Phone",
        "email",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        'ModifiedDate',
        'ModifiedUser'
    

    
    ];
}
