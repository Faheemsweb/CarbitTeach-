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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();

            // Main promotional headline (big text over image)
            $table->string('headline', 200)->nullable();           // e.g. "Official Launch Don't Miss!"

            // Subtitle or tagline
            $table->string('subtitle', 120)->nullable();           // e.g. "Global Offers"

            // The actual banner image (1920×750)
            $table->string('banner_image')->nullable();            // path like: "banners/2025/flash-sale-jan.jpg"

            // Countdown end time (most important!)
            $table->dateTime('ends_at')->nullable();               // auto-calculate days/hours/mins/secs in frontend

            // Promotion text
            $table->text('description')->nullable();               // longer text if needed below headline

            $table->boolean('is_active')->default(true);


            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countdown_banners');
    }
};
