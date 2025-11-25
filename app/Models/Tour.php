<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    function package() {
        return $this->belongsTo(Package::class,'package_id','id');
    }
    function banner() {
        return $this->belongsTo(BannerMaster::class,'banner_id','id');
    }
    
}
