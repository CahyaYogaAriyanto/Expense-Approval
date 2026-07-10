<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->onDelete('cascade');
            $table->string('payment_number')->unique();
            $table->foreignId('finance_id')->constrained('users')->onDelete('cascade');
            $table->decimal('paid_amount', 15, 2);
            $table->date('payment_date');
            $table->enum('status', ['Paid', 'Rejected'])->default('Paid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
