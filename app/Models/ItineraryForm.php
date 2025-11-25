<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItineraryForm extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'package_id',
        'package_select',
        'date',
        'adult',
        'children',
        'name',
        'phone',
        'email',
        'message',
    ];
}
