<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
    protected $fillable = [
        'agent_id',
        'taxpayer_id',
        'entity_name',
        'entity_city',
        'address',
        'post_code'
    ];

    public function agent()
    {
        return $this->hasMany(Agent::class);
    }
}
