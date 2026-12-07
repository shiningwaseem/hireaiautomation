<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('industries', 'service_slugs')) {
            Schema::table('industries', fn (Blueprint $t) => $t->json('service_slugs')->nullable()->after('tags'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('industries', 'service_slugs')) {
            Schema::table('industries', fn (Blueprint $t) => $t->dropColumn('service_slugs'));
        }
    }
};
