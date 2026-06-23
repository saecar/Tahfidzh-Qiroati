<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categori extends Model
{
    protected $fillable = [
        'keterangan',
    ];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}
