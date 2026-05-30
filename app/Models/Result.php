<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'analysis_id',
        'incident_type',
        'risk_score',
        'severity',
        'compliance_status',
        'recommendation',
        'source',
    ];

    public function analysis()
    {
        return $this->belongsTo(Analysis::class);
    }
    public function alerts()
{
    return $this->hasMany(Alert::class);
}
}