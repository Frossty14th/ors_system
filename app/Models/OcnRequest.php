<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OcnRequest extends Model
{
  use HasFactory;
  protected $table = 'ocn_requests';

  protected $fillable = [
    'document_no',
    'concern_department',
    'items_list',
    'requestor_name',
    'px_category',
    'case_no',
    'first_name',
    'middle_name',
    'last_name',
    'status'
  ];
}
