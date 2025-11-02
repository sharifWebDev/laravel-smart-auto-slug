<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string generate(string $text, string $separator = '-')
 * @method static string generateUnique(string $text, array $existingSlugs, string $separator = '-')
 * @method static bool validate(string $slug)
 *
 * @see \Sharifuddin\LaravelSmartAutoSlug\SmartAutoSlug
 */
final class SmartAutoSlug extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'smart-auto-slug';
    }
}
