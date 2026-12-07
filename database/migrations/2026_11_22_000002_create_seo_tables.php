<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected array $contentTables = ['services', 'industries', 'projects', 'posts', 'pages', 'campaigns'];

    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $t) {
            $t->id();
            $t->string('page_key')->unique();
            $t->string('title')->nullable();
            $t->string('description', 500)->nullable();
            $t->string('focus_keyword')->nullable();
            $t->string('keywords')->nullable();
            $t->string('og_title')->nullable();
            $t->string('og_description', 500)->nullable();
            $t->string('og_image')->nullable();
            $t->string('canonical')->nullable();
            $t->boolean('noindex')->default(false);
            $t->boolean('nofollow')->default(false);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_url');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->timestamp('last_hit_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('indexing_logs', function (Blueprint $t) {
            $t->id();
            $t->string('engine');
            $t->string('action');
            $t->unsignedInteger('urls_count')->default(0);
            $t->boolean('success')->default(false);
            $t->text('message')->nullable();
            $t->timestamps();
        });

        foreach ($this->contentTables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('focus_keyword')->nullable();
                $t->string('og_image')->nullable();
                $t->boolean('noindex')->default(false);
            });
        }
    }

    public function down(): void
    {
        foreach ($this->contentTables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['focus_keyword', 'og_image', 'noindex']));
        }
        Schema::dropIfExists('indexing_logs');
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('seo_metas');
    }
};
