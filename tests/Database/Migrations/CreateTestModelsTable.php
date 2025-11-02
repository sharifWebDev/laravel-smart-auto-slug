<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Use anonymous class for Laravel 8+ compatibility
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('test_models', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();

            // Use timestamps method for broader compatibility
            $table->timestamps();
        });

        Schema::create('custom_slug_models', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('url_slug')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_models');
        Schema::dropIfExists('custom_slug_models');
    }
};
