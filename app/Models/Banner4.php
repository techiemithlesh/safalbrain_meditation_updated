<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner4 extends Model
{
    use HasFactory;

    protected $fillable = ['bg_color', 'box_color', 'no_of_days'];

    public function descriptions()
    {
        return $this->hasMany(Banner4Description::class);
    }

}
