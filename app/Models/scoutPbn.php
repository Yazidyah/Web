<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class scoutPbn extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'pbn1', 'pbn2', 'pbn3', 'pbn4', 'tahunkmd', 'tahunkml', 'tahunkpd', 'tahunkpl', 'keg1', 'keg2', 'keg3', 'keg4', 'keg5', 'tp1', 'tp2', 'tp3', 'tp4', 'tp5',
    ];
    public function userProfile()
    {
        return $this->hasOne(userProfile::class, 'user_id');
    }
}