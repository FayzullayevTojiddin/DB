<?php

namespace App\Models;

use App\Traits\HasHistory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['fakultet_id', 'direction_id', 'kurator_id', 'title', 'is_active'])]
class Group extends Model
{
    use HasHistory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function fakultet(): BelongsTo
    {
        return $this->belongsTo(Fakultet::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function kurator(): BelongsTo
    {
        return $this->belongsTo(Kurator::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
