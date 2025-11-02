<?php

namespace Sharifuddin\LaravelSmartAutoSlug\Exceptions;

use Exception;

class SmartAutoSlugException extends Exception
{
    /**
     * Create a new exception for invalid model.
     */
    public static function invalidModel(string $modelClass): self
    {
        return new self(
            "Model [{$modelClass}] must implement slugable contract to use smart slug."
        );
    }

    /**
     * Create a new exception for invalid configuration.
     */
    public static function invalidConfiguration(string $key): self
    {
        return new self(
            "Invalid configuration key [{$key}] in smart-auto-slug config."
        );
    }

    /**
     * Create a new exception for relation error.
     */
    public static function relationError(string $relation, string $message): self
    {
        return new self(
            "Error sluging relation [{$relation}]: {$message}"
        );
    }
}
