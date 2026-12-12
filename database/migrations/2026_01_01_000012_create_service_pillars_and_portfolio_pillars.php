<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('service_pillars')) {
            Schema::create('service_pillars', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('pillar_tag', 20)->index(); // BUILD, RUN, SECURE
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->text('description');
                $table->json('capabilities')->nullable();
                $table->string('icon', 80)->default('fa-solid fa-layer-group');
                $table->string('cta_text')->nullable();
                $table->string('cta_action', 30)->default('open_ai'); // filter_portfolio, open_ai, link
                $table->string('cta_param')->nullable();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        Schema::table('portfolios', function (Blueprint $table) {
            if (! Schema::hasColumn('portfolios', 'pillars')) {
                $table->json('pillars')->nullable()->after('tech_stack');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_pillars');
        if (Schema::hasColumn('portfolios', 'pillars')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->dropColumn('pillars');
            });
        }
    }
};
