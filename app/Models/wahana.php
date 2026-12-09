<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class wahana extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_wahana',
        'deskripsi',
        'lokasi',
        'harga_tiket',
        'jam_operasional',
    ];

    public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}

public function images()
{
    return $this->hasMany(WahanaImage::class, 'wahana_id');
}

}