<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug;

use Illuminate\Support\Str;

final class SmartAutoSlug
{
    /**
     * Generate a slug from the given text.
     */
    public function generate(string $text, string $separator = '-'): string
    {
        return Str::slug($text, $separator);
    }

    /**
     * Generate a unique slug from the given text.
     */
    public function generateUnique(string $text, array $existingSlugs, string $separator = '-'): string
    {
        $baseSlug = $this->generate($text, $separator);
        $slug = $baseSlug;
        $counter = 1;

        while (in_array($slug, $existingSlugs, true)) {
            $slug = $baseSlug . $separator . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Validate if a string is a valid slug.
     */
    public function validate(string $slug): bool
    {
        return preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) === 1;
    }
}
