<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adunit extends Model
{
    use HasFactory;

    
     protected $table = 'ad_units';
     protected $fillable = ['website_id','adunit_name', 'adunit_id','ad_unit_size','ad_unit_code','ad_unit_type','status_flag'];


   
}