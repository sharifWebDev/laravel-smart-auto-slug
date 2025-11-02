<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Model;
use Sharifuddin\LaravelSmartAutoSlug\Traits\SmartAutoSlug;

final class TestModel extends Model
{
    use SmartAutoSlug;

    protected $table = 'test_models';

    protected $fillable = ['name', 'slug'];

    public $timestamps = false;
}
