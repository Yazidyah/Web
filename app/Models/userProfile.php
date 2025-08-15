<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'fullname', 'email', 'phone', 'goldar', 'tb', 'bb', 'address', 'kodpos', 'dom', 'agama', 'gender', 'images', 'tglahir', 'namesch1', 'domsch1', 'thsch1', 'namesch2', 'domsch2', 'thsch2', 'nameschfo1', 'domschfo1', 'thschfo1', 'nameschfo2', 'domschfo2', 'thschfo2'
    ];
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class,'user_id');
    }
    public function fixingProfile()
    {
        return $this->hasOne(fixingProfile::class, 'user_id');
    }
    public function carousels()
    {
        return $this->hasMany(Carousel::class, 'user_id');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
public function parentDetail()
{
    return $this->belongsTo(parentDetail::class, 'user_id');
}
public function scoutProfile()
{
    return $this->belongsTo(scoutProfile::class, 'user_id');
}


    public function prestasis()
    {
        return $this->hasMany(Prestasi::class, 'user_id');
    }
    
    
}
