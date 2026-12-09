<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WahanaImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'wahana_id',
        'image_path',
    ];

    public function wahana()
    {
        return $this->belongsTo(wahana::class, 'wahana_id');
    }
}