<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitAudit extends Model
{
    use HasFactory;

    protected $fillable = [
        'kit_id',
        'performed_by',
        'status',
        'notes',
        'started_at',
        'completed_at',
    ];

    public function kit()
    {
        return $this->belongsTo(PredefinedKit::class, 'kit_id');
    }

    public function lines()
    {
        return $this->hasMany(KitAuditLine::class);
    }
}
