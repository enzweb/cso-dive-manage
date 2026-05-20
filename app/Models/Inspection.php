<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'location_id',
        'category_id',
        'type',
        'notes',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function assets()
    {
        return $this->belongsToMany(Asset::class, 'asset_inspection');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'inspection_user');
    }
}
