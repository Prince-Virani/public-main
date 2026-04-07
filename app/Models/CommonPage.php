<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommonPage extends Model
{
    use HasFactory;
    protected $table = 'commonpages'; 
    protected $fillable = ['website_id','slug', 'page_name', 'content','status_flag' ];
}
