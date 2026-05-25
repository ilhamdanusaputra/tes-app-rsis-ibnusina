<?php

namespace App\Models;

use Database\Factories\AssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    /** @use HasFactory<AssessmentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'visit_id',
        'chief_complaint',
        'blood_pressure',
        'body_temperature',
        'body_weight',
        'initial_diagnosis',
        'therapy',
        'doctor_notes',
    ];

    /**
     * Get the visit that owns the assessment.
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
