<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitigasi extends Model
{
    Protected $table = 'mitigasi';
    protected $fillable = ['nama', 'lokasi', 'judul', 'deskripsi'];
}
