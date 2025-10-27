<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crew extends Model
{
    use HasFactory;

    protected $table = 'crew'; // because it's not pluralized

    protected $fillable = [
        'first_name',
        'last_name',
        'role',
        'phone_number',
        'nationality',
        'ship_id',
        'is_active',
    ];

    public function ship()
    {
        return $this->belongsTo(Ship::class);
    }
}
