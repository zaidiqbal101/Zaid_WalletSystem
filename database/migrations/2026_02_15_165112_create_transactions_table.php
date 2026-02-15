<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sender_id')->constrained('users');
        $table->foreignId('receiver_id')->constrained('users');
        $table->decimal('amount', 15, 2);
        $table->string('reference_id')->unique();
        $table->enum('status', ['success', 'failed']);
        $table->timestamps();

        $table->index('sender_id');
        $table->index('receiver_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
