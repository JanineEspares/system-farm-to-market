<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityGrade extends Model
{
    protected $primaryKey = 'grade_id';
    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'grade_type_id',
        'confidence_score',
        'method',
    ];

    protected $casts = [
        'confidence_score' => 'decimal:2',
    ];

    public function fruitBatch(): BelongsTo
    {
        return $this->belongsTo(FruitBatch::class, 'batch_id', 'batch_id');
    }

    public function gradeType(): BelongsTo
    {
        return $this->belongsTo(QualityGradeType::class, 'grade_type_id', 'grade_type_id');
    }
}
