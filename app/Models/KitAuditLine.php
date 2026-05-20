<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitAuditLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'kit_audit_id',
        'item_type',
        'item_id',
        'expected_qty',
        'actual_qty',
        'status',
        'comment',
    ];

    public function audit()
    {
        return $this->belongsTo(KitAudit::class, 'kit_audit_id');
    }
}
