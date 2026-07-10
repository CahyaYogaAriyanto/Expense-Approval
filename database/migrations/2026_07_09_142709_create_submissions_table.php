<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submission_number')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->text('description');
            $table->string('attachment')->nullable();
            $table->enum('status', [
                'Draft',
                'Submitted',
                'Waiting SPV Approval',
                'Waiting Manager Approval',
                'Waiting Director Approval',
                'Waiting Finance',
                'Paid',
                'Rejected'
            ])->default('Draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
