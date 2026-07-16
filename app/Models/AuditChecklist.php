<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditChecklist extends Model
{
    protected $fillable = [
        'vulnerability_id',
        'control_name',
        'check_item',
        'status',
    ];

    public function vulnerability()
    {
        return $this->belongsTo(Vulnerability::class);
    }
}