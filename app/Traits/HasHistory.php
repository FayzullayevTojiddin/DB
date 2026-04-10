<?php

namespace App\Traits;

use App\Models\History;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasHistory
{
    public static function bootHasHistory(): void
    {
        static::created(function ($model) {
            $model->recordHistory('created', [], $model->getAttributes());
        });

        static::updated(function ($model) {
            $dirty = $model->getDirty();
            if (!empty($dirty)) {
                $old = collect($dirty)->mapWithKeys(fn ($v, $k) => [$k => $model->getOriginal($k)])->toArray();
                $model->recordHistory('updated', $old, $dirty);
            }
        });

        static::deleted(function ($model) {
            $model->recordHistory('deleted', $model->getAttributes(), []);
        });
    }

    public function histories(): MorphMany
    {
        return $this->morphMany(History::class, 'historable');
    }

    protected function recordHistory(string $event, array $old, array $new): void
    {
        $developer = request()?->get('developer');

        $this->histories()->create([
            'event' => $event,
            'old_values' => $old,
            'new_values' => $new,
            'user_id' => auth()->id(),
            'developer_id' => $developer?->id,
            'ip_address' => request()?->ip(),
        ]);
    }
}
