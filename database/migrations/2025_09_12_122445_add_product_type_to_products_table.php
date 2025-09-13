<?php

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
        Schema::table('products', function (Blueprint $table) {
            $table->enum('product_type', ['cosmetics', 'electronics', 'fashion', 'general', 'car', 'house', 'land', 'real_estate'])
                  ->default('general')
                  ->after('category_id');
            
            $table->string('contact_phone')->nullable()->after('product_type');
            
            $table->boolean('is_active')->default(true)->after('contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['product_type', 'contact_phone', 'is_active']);
        });
    }
};
