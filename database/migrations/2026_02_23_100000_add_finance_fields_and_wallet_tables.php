<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // add fields to users
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'balance')) {
                    $table->decimal('balance', 15, 2)->default(0)->after('password');
                }
                if (!Schema::hasColumn('users', 'status')) {
                    $table->string('status')->default('active')->after('balance');
                }
                if (!Schema::hasColumn('users', 'last_activity')) {
                    $table->timestamp('last_activity')->nullable()->after('status');
                }
            });
        }

        // wallet transactions
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['credit','debit','bet','win','refund'])->index();
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('reference_id')->nullable()->index();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // orders
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('external_id')->nullable()->index();
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('pending')->index();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // payments
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->nullable();
            $table->string('transaction_id')->nullable()->index();
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('pending')->index();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // game sessions
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('game_code');
            $table->string('provider')->nullable();
            $table->decimal('balance_sent', 15, 2)->nullable();
            $table->string('status')->default('launched');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // processed transactions (webhook idempotency)
        Schema::create('processed_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('txn_id')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->decimal('amount', 15, 2)->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processed_transactions');
        Schema::dropIfExists('game_sessions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('wallet_transactions');

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'last_activity')) $table->dropColumn('last_activity');
                if (Schema::hasColumn('users', 'status')) $table->dropColumn('status');
                if (Schema::hasColumn('users', 'balance')) $table->dropColumn('balance');
            });
        }
    }
};
