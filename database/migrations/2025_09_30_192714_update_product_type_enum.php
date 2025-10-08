<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE products MODIFY COLUMN product_type ENUM('produit', 'real_estate', 'course') DEFAULT 'produit'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products MODIFY COLUMN product_type ENUM('produit', 'real_estate') DEFAULT 'produit'");
    }
};