<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('virtual_card_id')->nullable()->constrained('virtual_cards')->nullOnDelete();
            $table->string('reference', 64)->unique();
            $table->string('type', 32)->index(); // received | card_payment | funding | withdrawal | swap | referral_payout
            $table->string('title', 120);
            $table->string('subtitle', 80)->default('Demo Record');
            $table->string('flag', 4)->default('ng'); // ng | us
            $table->string('currency', 6)->default('NGN'); // NGN | USD
            $table->decimal('amount', 14, 2);
            $table->decimal('fee', 14, 2)->default(0.00);
            $table->string('status', 24)->default('Successful');
            $table->json('metadata')->nullable();
            $table->boolean('is_demo')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_transactions');
    }
};
