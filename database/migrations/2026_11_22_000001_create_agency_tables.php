<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $t) {
                $t->boolean('is_admin')->default(false)->after('password');
            });
        }

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->string('eyebrow')->nullable();
            $t->text('summary')->nullable();
            $t->longText('body')->nullable();
            $t->json('features')->nullable();
            $t->string('price_from')->nullable();
            $t->string('timeline')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_featured')->default(true);
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('industries', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();
            $t->text('summary')->nullable();
            $t->longText('body')->nullable();
            $t->json('tags')->nullable();
            $t->boolean('is_featured')->default(true);
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('category')->default('Web');
            $t->string('industry')->nullable();
            $t->string('client')->nullable();
            $t->text('summary')->nullable();
            $t->longText('problem')->nullable();
            $t->longText('solution')->nullable();
            $t->json('results')->nullable();
            $t->json('tech')->nullable();
            $t->string('image')->nullable();
            $t->string('url')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('steps', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('body')->nullable();
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('role')->nullable();
            $t->string('company')->nullable();
            $t->text('quote');
            $t->unsignedTinyInteger('rating')->default(5);
            $t->string('photo')->nullable();
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->string('group')->default('home');
            $t->boolean('is_active')->default(true);
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('cover')->nullable();
            $t->string('author')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('subtitle')->nullable();
            $t->longText('body')->nullable();
            $t->boolean('is_active')->default(true);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('badge')->nullable();
            $t->string('headline');
            $t->text('subheadline')->nullable();
            $t->json('bullets')->nullable();
            $t->longText('body')->nullable();
            $t->string('service_interest')->nullable();
            $t->string('form_title')->nullable();
            $t->string('cta_text')->nullable();
            $t->string('image')->nullable();
            $t->boolean('show_nav')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('views')->default(0);
            $t->unsignedInteger('leads_count')->default(0);
            $t->string('meta_title')->nullable();
            $t->string('meta_description', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('leads', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('website')->nullable();
            $t->string('country')->nullable();
            $t->string('service_interest')->nullable();
            $t->string('budget')->nullable();
            $t->text('message')->nullable();
            $t->string('source')->default('contact');
            $t->string('status')->default('new');
            $t->date('preferred_date')->nullable();
            $t->string('preferred_time')->nullable();
            $t->string('timezone')->nullable();
            $t->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $t->string('utm_source')->nullable();
            $t->string('utm_medium')->nullable();
            $t->string('utm_campaign')->nullable();
            $t->string('utm_term')->nullable();
            $t->string('utm_content')->nullable();
            $t->string('landing_page', 500)->nullable();
            $t->string('referrer', 500)->nullable();
            $t->string('ip', 64)->nullable();
            $t->decimal('deal_value', 12, 2)->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['status', 'source']);
        });

        Schema::create('audit_orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('email');
            $t->string('company')->nullable();
            $t->text('workflow')->nullable();
            $t->unsignedInteger('amount_cents');
            $t->string('currency', 3)->default('usd');
            $t->string('stripe_session_id')->nullable()->index();
            $t->string('status')->default('pending');
            $t->timestamp('paid_at')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('source')->nullable();
            $t->string('utm_campaign')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['subscribers', 'audit_orders', 'leads', 'campaigns', 'pages', 'posts', 'faqs', 'testimonials', 'steps', 'projects', 'industries', 'services', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
        }
    }
};
