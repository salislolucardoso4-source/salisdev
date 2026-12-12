<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_pillars', function (Blueprint $table) {
            if (! Schema::hasColumn('service_pillars', 'translations')) {
                $table->json('translations')->nullable()->after('capabilities');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('service_pillars', 'translations')) {
            Schema::table('service_pillars', function (Blueprint $table) {
                $table->dropColumn('translations');
            });
        }
    }
};
