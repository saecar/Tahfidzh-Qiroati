<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $fillable = [
        'gambar',
        'nomer_syahadah',
        'nama',
        'tanggal_lahir',
        'tanggal_ujian',
        'tanggal_pengesahan',
        'jenis_kelamin',
        'alamat',
        'jumlah_juz',
    ];

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'murid_id', 'id');
    }


}
