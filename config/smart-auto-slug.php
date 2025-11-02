<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default Slug Field
    |--------------------------------------------------------------------------
    |
    | This value defines the default database column name where the slug
    | will be stored when using the SmartAutoSlug trait.
    |
    */
    'default_slug_field' => 'slug',

    /*
    |--------------------------------------------------------------------------
    | Default Slug Source Field
    |--------------------------------------------------------------------------
    |
    | This value defines the default model attribute that will be used
    | as the source for generating slugs.
    |
    */
    'default_slug_source_field' => 'name',

    /*
    |--------------------------------------------------------------------------
    | Slug Separator
    |--------------------------------------------------------------------------
    |
    | This value defines the default separator used in slug generation.
    |
    */
    'separator' => '-',

    /*
    |--------------------------------------------------------------------------
    | Maximum Slug Length
    |--------------------------------------------------------------------------
    |
    | This value defines the maximum length for generated slugs.
    | Set to null for no limit.
    |
    */
    'max_length' => 255,

    /*
    |--------------------------------------------------------------------------
    | Force Lowercase
    |--------------------------------------------------------------------------
    |
    | This value determines if slugs should be forced to lowercase.
    |
    */
    'force_lowercase' => true,

];
