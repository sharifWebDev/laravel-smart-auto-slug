<?php

declare(strict_types=1);

namespace Sharifuddin\LaravelSmartAutoSlug\Tests\Unit\Traits;

use Sharifuddin\LaravelSmartAutoSlug\Tests\TestCase;
use Sharifuddin\LaravelSmartAutoSlug\Tests\Unit\Models\CustomSlugModel;
use Sharifuddin\LaravelSmartAutoSlug\Tests\Unit\Models\TestModel;

final class SmartAutoSlugTest extends TestCase
{
    /** @test */
    public function it_generates_slug_on_model_creation(): void
    {
        $model = TestModel::create(['name' => 'Test Model Name']);

        $this->assertSame('test-model-name', $model->slug);
    }

    /** @test */
    public function it_generates_unique_slugs_for_duplicate_names(): void
    {
        $model1 = TestModel::create(['name' => 'Test Model']);
        $model2 = TestModel::create(['name' => 'Test Model']);

        $this->assertSame('test-model', $model1->slug);
        $this->assertSame('test-model-1', $model2->slug);
    }

    /** @test */
    public function it_updates_slug_when_source_field_changes(): void
    {
        $model = TestModel::create(['name' => 'Original Name']);
        $originalSlug = $model->slug;

        $model->update(['name' => 'Updated Name']);

        $this->assertNotSame($originalSlug, $model->slug);
        $this->assertSame('updated-name', $model->slug);
    }

    /** @test */
    public function it_uses_custom_slug_and_source_fields(): void
    {
        $model = CustomSlugModel::create(['title' => 'Test Title']);

        $this->assertSame('test-title', $model->url_slug);
    }

    /** @test */
    public function it_handles_special_characters_in_slug_generation(): void
    {
        $model = TestModel::create(['name' => 'Test Model & Special @ Characters!']);

        $this->assertSame('test-model-special-characters', $model->slug);
    }

    /** @test */
    public function it_can_manually_regenerate_slug(): void
    {
        $model = TestModel::create(['name' => 'Original Name']);
        $model->name = 'New Name';
        $result = $model->regenerateSlug();

        $this->assertTrue($result);
        $this->assertSame('new-name', $model->slug);
    }

    /** @test */
    public function it_does_not_generate_slug_when_source_field_is_empty(): void
    {
        $model = new TestModel();
        $model->name = '';
        $model->save();

        $this->assertNull($model->slug);
    }

    /** @test */
    public function it_handles_multiple_duplicates_correctly(): void
    {
        TestModel::create(['name' => 'Test']);
        TestModel::create(['name' => 'Test']);
        $model3 = TestModel::create(['name' => 'Test']);

        $this->assertSame('test-2', $model3->slug);
    }
}
