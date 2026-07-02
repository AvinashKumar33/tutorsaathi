<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tuition_requests', function (Blueprint $table) {
            $table->id();

            // Parties
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();

            // What the student needs (also shown to tutor as hints)
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('class_level_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('mode', ['home', 'online', 'both'])->default('both');
            $table->string('area')->nullable();
            $table->string('preferred_time')->nullable();

            // PROTECTED contact details — never shown to tutor before release.
            $table->string('student_name');
            $table->string('parent_name')->nullable();
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('message')->nullable();

            // Lifecycle + admin-controlled lead release
            $table->enum('status', ['pending', 'accepted', 'rejected', 'completed', 'cancelled'])
                ->default('pending');
            $table->boolean('contact_released')->default(false);
            $table->timestamp('released_at')->nullable();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['tutor_profile_id', 'status']);
            $table->index(['contact_released', 'status']);
            $table->index('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tuition_requests');
    }
};
