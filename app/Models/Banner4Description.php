<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner4Description extends Model
{
    use HasFactory;

    use HasFactory;
    protected $fillable = ['banner4_id', 'day_number', 'description'];

    public function banner4()
    {
        return $this->belongsTo(Banner4::class);
    }
}
