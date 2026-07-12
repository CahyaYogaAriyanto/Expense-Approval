<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('company_balances', function (Blueprint $table) {
            $table->id();
            $table->decimal('balance', 20, 2)->default(0)->comment('Saldo perusahaan saat ini');
            $table->timestamps();
        });

        // Insert initial balance (bisa disesuaikan)
        DB::table('company_balances')->insert([
            'balance' => 100000000, // 100 juta sebagai saldo awal
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_balances');
    }
};
