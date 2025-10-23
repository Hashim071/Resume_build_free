<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'image',
        'html',
        'css',
        'status',
    ];

    /**
     * Each template belongs to one region
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}
