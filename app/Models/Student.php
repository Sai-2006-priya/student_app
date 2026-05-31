<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
    'id',
    'name',
    'gender',
    'dob',
    'reg_no',
    'department',
    'notes'
];
}
