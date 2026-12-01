<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_payment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_invoice_id')->nullable()->constrained('billing_invoices')->nullOnDelete();
            $table->string('provider', 30);
            $table->string('provider_event_id', 191)->nullable();
            $table->string('provider_reference', 191)->nullable();
            $table->string('status', 20);
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'provider_event_id']);
            $table->index(['billing_invoice_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_payment_events');
    }
};
