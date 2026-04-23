<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    // All allowed fields must be inside this single array
    protected $fillable = [
        'requestor_name', 
        'employee_no', 
        'ocn_type', 
        'purpose', 
        'status',
        'concern_department', 
        'px_category', 
        'case_no', 
        'first_name', 
        'middle_name', 
        'last_name',
        'document_no', 
        'item_description', 
        'quantity'
    ];
}