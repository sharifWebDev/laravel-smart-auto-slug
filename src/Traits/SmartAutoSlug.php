<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @mixin Model
 */
trait SmartAutoSlug
{
    /**
     * Boot the trait and register model event listeners.
     */
    public static function bootSmartAutoSlug(): void
    {
        static::creating(function (Model $model): void {
            $model->generateSlug();
        });

        static::updating(function (Model $model): void {
            if ($model->isDirty($model->getSlugSourceField())) {
                $model->generateSlug();
            }
        });
    }

    /**
     * Generate a unique slug and assign it to the model.
     */
    protected function generateSlug(): void
    {
        $slugField = $this->getSlugField();
        $sourceField = $this->getSlugSourceField();

        if (empty($this->{$sourceField})) {
            return;
        }

        $baseSlug = Str::slug($this->{$sourceField}, $this->getSlugSeparator());

        $this->{$slugField} = DB::transaction(function () use ($baseSlug, $slugField) {
            return $this->generateUniqueSlug($baseSlug, $slugField);
        });
    }

    /**
     * Generate a unique slug within a transaction.
     */
    private function generateUniqueSlug(string $baseSlug, string $slugField): string
    {
        $query = static::query()
            ->select($slugField)
            ->where($slugField, 'LIKE', $baseSlug . '%');

        if ($this->exists) {
            $query->where($this->getKeyName(), '!=', $this->getKey());
        }

        $existingSlugs = $query->lockForUpdate()
            ->pluck($slugField)
            ->toArray();

        if (! in_array($baseSlug, $existingSlugs, true)) {
            return $baseSlug;
        }

        $maxNumber = $this->findMaxSlugNumber($baseSlug, $existingSlugs);

        return $baseSlug . $this->getSlugSeparator() . ($maxNumber + 1);
    }

    /**
     * Find the maximum number used in existing slugs.
     */
    private function findMaxSlugNumber(string $baseSlug, array $existingSlugs): int
    {
        $max = 0;
        $pattern = '/^' . preg_quote($baseSlug, '/') . $this->getSlugSeparator() . '(\d+)$/';

        foreach ($existingSlugs as $existingSlug) {
            if (preg_match($pattern, $existingSlug, $matches)) {
                $num = (int) $matches[1];
                $max = max($max, $num);
            }
        }

        return $max;
    }

    /**
     * Get the slug field name.
     */
    protected function getSlugField(): string
    {
        return property_exists($this, 'slugField')
            ? $this->slugField
            : config('smart-auto-slug.default_slug_field', 'slug');
    }

    /**
     * Get the slug source field name.
     */
    protected function getSlugSourceField(): string
    {
        return property_exists($this, 'slugSourceField')
            ? $this->slugSourceField
            : config('smart-auto-slug.default_slug_source_field', 'name');
    }

    /**
     * Get the slug separator.
     */
    protected function getSlugSeparator(): string
    {
        return config('smart-auto-slug.separator', '-');
    }

    /**
     * Manually regenerate slug for the model.
     */
    public function regenerateSlug(): bool
    {
        $this->generateSlug();

        if ($this->exists) {
            return $this->save();
        }

        return false;
    }
}
