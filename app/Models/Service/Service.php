<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
    'item_name',
    'registration_number',
    'description_damage',
    'damage_photo_path',
    'description_repair',
    'repaired_photo_path',
    'status',
    'started_at',
    'finished_at',
];


    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
