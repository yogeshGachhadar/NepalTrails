<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panorama extends Model
{
    protected $fillable = ['file_path', 'title', 'package_id'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

}
