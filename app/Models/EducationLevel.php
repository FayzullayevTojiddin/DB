<?php

namespace App\Models;

use App\Traits\HasHistory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'is_active'])]
class EducationLevel extends Model
{
    use HasHistory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function directions(): HasMany
    {
        return $this->hasMany(Direction::class);
    }
}
