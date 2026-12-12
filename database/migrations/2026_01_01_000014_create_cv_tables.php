<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cv_profiles')) {
            Schema::create('cv_profiles', function (Blueprint $table) {
                $table->id();
                $table->string('full_name');
                $table->string('headline');
                $table->string('location')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->string('years_experience', 40)->nullable();
                $table->string('countries_experience')->nullable();
                $table->text('summary')->nullable();
                $table->json('languages')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cv_entries')) {
            Schema::create('cv_entries', function (Blueprint $table) {
                $table->id();
                $table->string('section_type', 30)->index(); // experience, education, certification, publication, organization
                $table->string('title');
                $table->string('organization')->nullable();
                $table->string('period', 80)->nullable();
                $table->string('location', 120)->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_entries');
        Schema::dropIfExists('cv_profiles');
    }
};
