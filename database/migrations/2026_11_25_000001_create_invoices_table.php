<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices')) {
            return;
        }
        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('number', 40)->unique();
            $t->string('token', 64)->unique();
            $t->foreignId('audit_order_id')->nullable()->constrained('audit_orders')->nullOnDelete();
            $t->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $t->string('client_name', 150);
            $t->string('client_email', 190);
            $t->string('client_company', 150)->nullable();
            $t->text('client_address')->nullable();
            $t->json('items');
            $t->string('currency', 3)->default('usd');
            $t->unsignedBigInteger('total_cents')->default(0);
            $t->date('issue_date');
            $t->date('due_date')->nullable();
            $t->string('status', 20)->default('draft')->index();
            $t->string('payment_link', 500)->nullable();
            $t->text('notes')->nullable();
            $t->timestamp('sent_at')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
