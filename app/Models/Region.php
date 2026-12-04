<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'nominative_name'];

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function citySetting()
    {
        return $this->hasOne(CitySetting::class);
    }
}
