<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'admin';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'username',
        'password',
        'gambar',
        'level',
        'status'
    ];

    // Mengembalikan URL gambar otomatis
    public function getGambarUrlAttribute()
    {
        if (!$this->gambar) {
            return url('storage/default.png');
        }

        return url('storage/' . $this->gambar);
    }
}