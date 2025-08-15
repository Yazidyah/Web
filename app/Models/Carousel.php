<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carousel extends Model
{
    use HasFactory;
    protected $fillable = [
       'images', 'user_id', 'judulcarousel'
    ];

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
        return $this->belongsTo(PembinaProfile::class);
    }

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class);
    }
}