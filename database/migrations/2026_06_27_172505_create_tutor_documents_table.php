<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['id_proof', 'qualification', 'experience', 'other'])->default('other');
            $table->string('original_name');
            $table->string('path');                    // private disk path
            $table->string('mime_type', 100)->nullable();
            $table->unsignedInteger('size')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index('tutor_profile_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_documents');
    }
};
