<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique()->nullable();

            // Foreign keys
            $table->foreignId('brand_id')->constrained()->onDelete('restrict');
            $table->foreignId('category_id')->constrained()->onDelete('restrict');

            // Product specifications
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('processor')->nullable();
            $table->string('processor_generation')->nullable();
            $table->string('ram_size')->nullable();
            $table->string('ram_type')->nullable();
            $table->string('storage_type')->nullable();
            $table->string('storage_capacity')->nullable();
            $table->string('graphics_card')->nullable();
            $table->string('screen_size')->nullable();
            $table->string('screen_resolution')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('battery_life')->nullable();
            $table->string('weight')->nullable();
            $table->string('color')->nullable();

            // Pricing
            $table->decimal('base_price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->decimal('compare_price', 10, 2)->nullable();

            // Inventory
            $table->integer('stock_quantity')->default(0);
            $table->integer('low_stock_threshold')->default(5);

            // Status flags
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            // Images
            $table->string('front_image')->nullable();
            $table->string('back_image')->nullable();
            $table->json('gallery_images')->nullable();

            // Upgrade options and configurations
            $table->json('storage_upgrade_options')->nullable()->comment('JSON array of storage upgrade options with price adjustments');
            $table->json('ram_upgrade_options')->nullable()->comment('JSON array of RAM upgrade options with price adjustments');
            $table->json('configurable_attributes')->nullable()->comment('JSON object for configurable attributes like RAM, SSD, etc.');
            $table->json('base_configuration')->nullable()->comment('JSON object representing base configuration');

            // Timestamps
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['brand_id', 'category_id']);
            $table->index('selling_price');
            $table->index('is_featured');
            $table->index('is_active');
            $table->index('created_at');
        });

        // Optional: Create product_upgrade_options table
        Schema::create('product_upgrade_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('upgrade_type', ['storage', 'ram', 'graphics', 'display', 'other']);
            $table->string('option_name');
            $table->string('option_value');
            $table->decimal('price_adjustment', 10, 2);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['product_id', 'upgrade_type']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_upgrade_options');
        Schema::dropIfExists('products');
    }
};
