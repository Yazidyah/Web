<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $fillable = [
        'kegiatan', 'tanggalkeg', 'tempatkeg', 'tahunkeg', 'juara', 'kategori', 'user_profile_id', 'tingkat'
    ];
    public function userProfile()
    {
        return $this->belongsTo(userProfile::class, 'user_id');
    }
}
