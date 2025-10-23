<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'description',
        'status',
    ];

     /**
     * A region can have many templates
     */
    public function templates()
    {
        return $this->hasMany(Template::class);
    }
}
