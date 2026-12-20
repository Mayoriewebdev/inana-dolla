<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference', 64)->unique();
            $table->string('mode', 20)->default('create'); // create | topup | deposit
            $table->foreignId('target_card_id')->nullable()->constrained('virtual_cards')->nullOnDelete();
            $table->string('holder_name', 100)->nullable();
            $table->string('card_color', 20)->default('black');
            $table->string('card_network', 20)->default('Mastercard');
            $table->decimal('amount_usd', 14, 2);
            $table->decimal('creation_fee_usd', 14, 2)->default(0.00);
            $table->decimal('funding_fee_usd', 14, 2)->default(0.00);
            $table->decimal('exchange_rate', 12, 2);
            $table->decimal('total_ngn', 14, 2);
            $table->string('bank_holder', 120);
            $table->string('bank_number', 32);
            $table->string('status', 24)->default('pending'); // pending | completed | expired
            $table->timestamp('expires_at');
            $table->timestamp('completed_at')->nullable();
            $table->boolean('is_demo')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_transfers');
    }
};
