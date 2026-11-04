<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UnitPendidikan extends Model
{
    protected $table = 'unit_pendidikan';
    protected $primaryKey = 'id_unit';

    protected $fillable = [
        'id_yayasan',
        'nama_unit',
        'alamat_unit',
    ];

    public function yayasan(): BelongsTo
    {
        return $this->belongsTo(Yayasan::class, 'id_yayasan', 'id_yayasan');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_unit', 'id_unit');
    }

    public function guru(): HasMany
    {
        return $this->hasMany(Guru::class, 'id_unit', 'id_unit');
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'id_unit', 'id_unit');
    }
}
