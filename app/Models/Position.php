<?php

namespace App\Models;

use App\Traits\HasHistory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'is_active'])]
class Position extends Model
{
    use HasHistory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
