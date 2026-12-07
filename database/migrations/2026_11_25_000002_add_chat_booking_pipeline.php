<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $t) {
            if (! Schema::hasColumn('leads', 'booked_at')) {
                $t->dateTime('booked_at')->nullable()->index();
            }
            if (! Schema::hasColumn('leads', 'follow_up_at')) {
                $t->date('follow_up_at')->nullable()->index();
            }
        });

        if (! Schema::hasTable('chat_conversations')) {
            Schema::create('chat_conversations', function (Blueprint $t) {
                $t->id();
                $t->string('token', 48)->unique();
                $t->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
                $t->longText('messages')->nullable();
                $t->unsignedInteger('message_count')->default(0);
                $t->string('page', 500)->nullable();
                $t->string('ip', 64)->nullable();
                $t->timestamps();
            });
        }

        Schema::table('industries', function (Blueprint $t) {
            if (! Schema::hasColumn('industries', 'pains')) {
                $t->text('pains')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_conversations');
        Schema::table('leads', function (Blueprint $t) {
            $t->dropColumn(['booked_at', 'follow_up_at']);
        });
        Schema::table('industries', function (Blueprint $t) {
            $t->dropColumn('pains');
        });
    }
};
