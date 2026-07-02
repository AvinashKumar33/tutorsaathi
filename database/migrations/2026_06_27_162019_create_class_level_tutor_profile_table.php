<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_level_tutor_profile', function (Blueprint $table) {
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_level_id')->constrained()->cascadeOnDelete();

            $table->primary(['tutor_profile_id', 'class_level_id']);
            $table->index('class_level_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_level_tutor_profile');
    }
};
