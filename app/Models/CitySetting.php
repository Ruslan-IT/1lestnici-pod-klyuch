<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'phone_number1',
        'phone_number2',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}
