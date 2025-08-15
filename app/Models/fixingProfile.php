<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fixingProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'alasan', 'tahun_masuk', 'kelas', 'tingkatan',
    ];
    public function userProfile()
    {
        return $this->belongsTo(userProfile::class, 'user_id');
    }
}