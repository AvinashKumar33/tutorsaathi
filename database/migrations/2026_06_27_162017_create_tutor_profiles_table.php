<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();

            // Presentation
            $table->string('photo')->nullable();
            $table->string('headline')->nullable();
            $table->text('bio')->nullable();
            $table->string('qualification')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);

            // Teaching details
            $table->enum('teaching_mode', ['home', 'online', 'both'])->default('both');
            $table->foreignId('board_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('fee_min')->nullable();
            $table->unsignedInteger('fee_max')->nullable();
            $table->enum('fee_type', ['hourly', 'monthly'])->default('monthly');
            $table->string('availability_text')->nullable();

            // Location / service area
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->string('area')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Verification + ranking (denormalised rating for fast listing)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Composite index for the public listing query (approved + filters).
            $table->index(['status', 'is_featured', 'city_id', 'teaching_mode']);
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_profiles');
    }
};
