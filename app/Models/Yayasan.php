<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Yayasan extends Model
{
    protected $table = 'yayasan';
    protected $primaryKey = 'id_yayasan';

    protected $fillable = [
        'nama_yayasan',
        'alamat',
        'email',
        'no_telepon',
        'deskripsi',
    ];

    public function unitPendidikan(): HasMany
    {
        return $this->hasMany(UnitPendidikan::class, 'id_yayasan', 'id_yayasan');
    }
}
