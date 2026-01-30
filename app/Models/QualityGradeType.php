<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QualityGradeType extends Model
{
    protected $primaryKey = 'grade_type_id';

    protected $fillable = [
        'grade_label',
        'description',
    ];

    public function qualityGrades(): HasMany
    {
        return $this->hasMany(QualityGrade::class, 'grade_type_id', 'grade_type_id');
    }
}
