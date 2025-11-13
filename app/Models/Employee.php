<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'current_address',
        'permanent_address',
        'photo',
        'joining_date',
        'id_number',
        'id_photo',
        'username',
        'password',
    ];
    protected $hidden = [
        'password',
    ];
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}
