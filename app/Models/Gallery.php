<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title','category','description','location','image','taken_at','sort_order','is_active'];
}
