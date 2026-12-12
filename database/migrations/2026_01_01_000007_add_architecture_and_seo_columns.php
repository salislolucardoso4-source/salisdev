<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            if (! Schema::hasColumn('portfolios', 'architecture_diagram')) {
                $table->string('architecture_diagram')->nullable()->after('thumbnail');
            }
            if (! Schema::hasColumn('portfolios', 'impact_metrics')) {
                $table->json('impact_metrics')->nullable()->after('tech_stack');
            }
            if (! Schema::hasColumn('portfolios', 'views')) {
                $table->unsignedInteger('views')->default(0)->after('sort_order');
            }
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('blog_posts', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('title');
            }
            if (! Schema::hasColumn('blog_posts', 'meta_description')) {
                $table->string('meta_description', 320)->nullable()->after('meta_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['architecture_diagram', 'impact_metrics', 'views']);
        });
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
    }
};
