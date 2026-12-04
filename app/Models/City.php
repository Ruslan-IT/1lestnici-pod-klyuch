<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'name_meta', 'region_id', 'nominative_name'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function citySetting()
    {
        return $this->region->citySetting();
    }
}
