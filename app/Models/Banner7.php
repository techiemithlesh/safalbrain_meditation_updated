<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner7 extends Model
{
    use HasFactory;

    protected $fillable = [
        'bg_color',
        'box_bg_color',
        'box_txt_color',
        'desc_txt_color',
        'desc1',
        'desc2',
        'desc3',
    ];


}
