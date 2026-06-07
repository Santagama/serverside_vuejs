<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('money_lover_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('money_lover_categories');
            $table->foreignId('wallet_id')->constrained('money_lover_wallets');
            $table->unsignedBigInteger('amount');
            $table->string('note')->nullable();
            $table->date('date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('money_lover_transactions');
    }
};
