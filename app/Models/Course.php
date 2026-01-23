<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Course extends Model
{
    // Il faut écrire $fillable (avec un $) et non \
    protected $fillable = ['title', 'description'];
};