<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Agent extends Authenticatable
{
    protected $guard = 'agent';
    use HasFactory;
    protected $fillable = [
        'user_name',
        'agency_name',
        'first_name',
        'last_name',
        'address',
        'post_code',
        'account_email',
        'phone',
        'website',
        'agent_type',
        'password',
        'city',
        'state',
        'country',
        'store_manager_name',
        'store_email',
        'store_manager_email',
        'selling_currency',
        'iata_number',
        'store_id',
        'business_id'

    ];

    protected $hidden = [
        'password',
    ];

    public function subAgent()
    {
        return $this->hasMany(SubAgent::class);
    }
    public function employee()
    {
        return $this->hasMany(SubAgent::class);
    }
    
}
