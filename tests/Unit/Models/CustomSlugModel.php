<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Model;
use Sharifuddin\LaravelSmartAutoSlug\Traits\SmartAutoSlug;

final class CustomSlugModel extends Model
{
    use SmartAutoSlug;

    protected $table = 'custom_slug_models';

    protected $fillable = ['title', 'url_slug'];

    public $timestamps = false;

    protected string $slugField = 'url_slug';

    protected string $slugSourceField = 'title';
}
