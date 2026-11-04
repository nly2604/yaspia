<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Akun extends Model implements AuthenticatableContract
{
    use Authenticatable;

    protected $table = 'akun';
    protected $primaryKey = 'id_akun';

    protected $fillable = [
        'username',
        'password_hash',
        'role',
        'status',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_akun', 'id_akun');
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class, 'id_akun', 'id_akun');
    }

    public function admin(): HasOne
    {
        return $this->hasOne(Admin::class, 'id_akun', 'id_akun');
    }
}
