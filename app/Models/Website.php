<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    use HasFactory;
    protected $table = 'websites';
    protected $fillable = ['id','website_name','company_name', 'company_address', 'email', 'contact', 'logo_path','favicon_path','domain','website_theme','status_flag','is_ads_live'];
}
