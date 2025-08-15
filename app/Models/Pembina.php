<?php

namespace App\Models;

use App\Notifications\NewResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pembina extends Authenticatable
{
    use HasFactory, Notifiable;
    public function sendPasswordResetNotification($token){
        $this->notify(new NewResetPasswordNotification($token));
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'user_profile_id');
    }
    public function fixingPbn()
    {
        return $this->hasOne(fixingPbn::class, 'user_id');
    }
    public function hasRole($role)
    {
        return $this->role == $role;
    }
}




