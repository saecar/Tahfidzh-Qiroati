<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = [
        'murid_id',
        'juz_ke',
        'nilai',
        'categori_id',
    ];
     

    public function murid()
    {
        return $this->belongsTo(Murid::class, 'murid_id','id');
    }
    public function categori()
    {
    return $this->belongsTo(Categori::class, 'categori_id', 'id');
    }


}
