<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Kegiatan extends Model
{
    use HasFactory;
    protected $fillable = [
        'judulkeg', 'tanggalkeg', 'ambalan', 'keterangan', 'images', 'slug', 'penulis'
    ];

    use Sluggable;

    public function Sluggable():array{
        return
        [
            'slug'=>
            [
                'source'=> 'judulkeg'
            ]
            ];
    }

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
    public function pembina()
{
    return $this->belongsTo(Pembina::class, 'user_id');
}
public function pembinaProfile()
    {
        return $this->belongsTo(PembinaProfile::class, 'user_id');
    }

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class, 'user_id');
    }
}

