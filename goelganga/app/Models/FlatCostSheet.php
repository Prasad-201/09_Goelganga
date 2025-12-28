<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlatCostSheet extends Model
{
    use HasFactory;

    protected $table = 'flat_cost_sheets';

    protected $fillable = [
        'full_name',
        'mobile_number',
        'email',
        'flat_num',

        'type',
        'area',
        'rate',
        'carpet_area',

        'agreement_cost',
        'mseb',
        'society',
        'club_house',

        'stamp_duty',
        'registration',
        'maintenance',
        'gst',

        'total_cost'
    ];
}
