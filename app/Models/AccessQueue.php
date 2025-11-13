<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessQueue extends Model
{
    use HasFactory;
     public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }
    public function contact()
    {
        return $this->hasOne(PassengerContact::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
    public function refund()
    {
        return $this->hasOne(Refund
        ::class);
    }
}
