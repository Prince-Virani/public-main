<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    // Fillable properties to allow mass assignment
    protected $table = 'ad_units';
     protected $fillable = ['website_id','adunit_name', 'adunit_id','ad_unit_size','ad_unit_code','ad_unit_type','is_lazy','status_flag'];


   
}