<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('plan_expires_at')->nullable();
        });

        Schema::create('plan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan', 10);
            $table->string('payment_method', 12);
            $table->string('provider', 40)->nullable();
            $table->string('provider_reference', 120)->nullable()->unique();
            $table->string('idempotency_key', 64)->unique();
            $table->unsignedBigInteger('amount');
            $table->char('currency', 3)->default('PKR');
            $table->string('status', 12)->default('pending')->index();
            $table->text('checkout_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_payments');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('plan_expires_at');
        });
    }
};
