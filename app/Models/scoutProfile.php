<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class scoutProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'siaga_cb1', 'siaga_cb2', 'siaga_cb3', 'siaga_cb4', 'tahunM', 'tahunB', 'tahunT', 'tahunG', 'jumlahM', 'jumlahB', 'jumlahT', 'jumlah', 'tkkM', 'tkkB', 'tkkT', 'keg1', 'keg2', 'keg3', 'keg4', 'keg5', 'penggalang_cb1', 'penggalang_cb2', 'penggalang_cb3', 'penggalang_cb4', 'tahunRM', 'tahunRK', 'tahunTR', 'tahunpG', 'jumlahRM', 'jumlahRK', 'jumlahTR', 'jumlahG', 'tkkRM', 'tkkRK', 'tkkTR', 'kegp1', 'kegp2', 'kegp3', 'kegp4', 'kegp5'
    ];
    public function userProfile()
    {
        return $this->hasOne(userProfile::class, 'user_id');
    }
}
