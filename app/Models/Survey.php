<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'name','mobile','email','gender',
        'marital_status','father_name','husband_name',
        'mother_name','children','children_count'
    ];
}