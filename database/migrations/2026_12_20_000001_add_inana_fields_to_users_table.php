<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->index()->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('phone', 32)->nullable()->after('is_active');
            $table->string('referral_code', 24)->nullable()->unique()->after('phone');
            $table->foreignId('referred_by_id')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
            $table->decimal('demo_balance_usd', 14, 2)->default(0.00)->after('referred_by_id');
            $table->timestamp('terms_accepted_at')->nullable()->after('demo_balance_usd');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by_id');
            $table->dropColumn([
                'role',
                'is_active',
                'phone',
                'referral_code',
                'demo_balance_usd',
                'terms_accepted_at',
            ]);
        });
    }
};
