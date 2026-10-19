<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            $table->string('sender_name');
            $table->string('sender_country');
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('exchange_rate', 15, 4)->default(1);
            $table->decimal('local_amount', 15, 2)->default(0);
            $table->decimal('commission', 15, 2)->default(0);
            $table->enum('type', ['send', 'receive'])->default('receive');
            $table->enum('status', ['received', 'validated', 'settled', 'paid'])->default('received');
            $table->foreignId('settlement_id')->nullable()->constrained('settlements')->nullOnDelete();
            $table->date('transaction_date')->nullable();
            $table->timestamps();

            $table->index(['status', 'transaction_date']);
            $table->index('agent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
