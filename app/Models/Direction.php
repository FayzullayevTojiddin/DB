<?php

namespace App\Models;

use App\Traits\HasHistory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'code', 'education_level_id', 'education_form_id', 'description', 'is_active'])]
class Direction extends Model
{
    use HasHistory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function educationForm(): BelongsTo
    {
        return $this->belongsTo(EducationForm::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
}
