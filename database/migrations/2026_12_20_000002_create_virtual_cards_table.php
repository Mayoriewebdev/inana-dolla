<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('holder_name', 100);
            $table->string('color', 20)->default('black'); // black | gold
            $table->string('network', 20)->default('Mastercard'); // Mastercard | Visa
            $table->decimal('balance_usd', 14, 2)->default(0.00);
            $table->string('last4', 4);
            $table->text('card_number'); // encrypted cast
            $table->string('expiry', 5)->default('06/29');
            $table->text('cvv'); // encrypted cast
            $table->string('billing_address', 255)->default('1209 Orange St, Wilmington, DE 19801, US');
            $table->boolean('is_frozen')->default(false);
            $table->boolean('is_demo')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('virtual_cards');
    }
};
