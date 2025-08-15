<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fixingPbn extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','alasan'
    ];
    public function Pembina()
    {
        return $this->belongsTo(Pembina::class, 'user_id');
    }
    public function pembinaProfile()
    {
        return $this->belongsTo(pembinaProfile::class, 'user_id');
    }
}