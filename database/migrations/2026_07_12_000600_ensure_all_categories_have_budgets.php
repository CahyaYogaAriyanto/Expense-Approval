<?php

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan semua kategori memiliki budget
        $categories = Category::doesntHave('budget')->get();
        
        foreach ($categories as $category) {
            Budget::create([
                'category_id' => $category->id,
                'budget' => 0,
                'used_budget' => 0,
                'remaining_budget' => 0,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena ini hanya menambahkan data
    }
};
