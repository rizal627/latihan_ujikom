<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak mengikuti konvensi Laravel (plural dari nama model)
    // protected $table = 'reseps';

    /**
     * The attributes that are mass assignable.
     * Atribut yang dapat diisi secara massal (melalui create atau update).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'notta',
        'fre_obat',
    ];
}
