<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class parentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'namef', 'emailf', 'goldarf', 'addressf', 'phonef', 'kodposf', 'domf', 'agamaf', 'tlahirf', 'tglahirf', 'nameschf1', 'domschf1', 'thschf1', 'nameschf2', 'domschf2', 'thschf2', 'namem', 'emailm', 'goldarm', 'addressm', 'phonem', 'kodposm', 'domm', 'agamam', 'tlahirm', 'tglahirm', 'nameschm1', 'domschm1', 'thschm1', 'nameschm2', 'domschm2', 'thschm2'
    ];
    public function userProfile()
    {
        return $this->hasOne(userProfile::class, 'user_id');
    }
}