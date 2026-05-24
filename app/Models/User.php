<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';
    protected $fillable = [
    'name',
    'email',
    'password',
    'id_vai_tro',     
    'so_dien_thoai',  
    'anh_dai_dien',  
    'dia_chi',        
    'gioi_tinh',      
    'ngay_sinh',      
    'status',
    'activation_token',
    'token_kich_hoat',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'activation_token',
        
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function Admin()
    {
        // Quy ước: role_id = 1 là Admin, 2 là User
        return $this->id_vai_tro === 1;
    }
    public function isActive()
    {
        return $this->status == 1;
    }
}