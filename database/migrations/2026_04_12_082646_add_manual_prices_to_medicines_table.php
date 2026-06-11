<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // Perakende ve Spot için manuel satış fiyatları (Alış fiyatından bağımsız)
            $table->decimal('retail_sale_price', 10, 2)->nullable()->after('purchase_price');
            $table->decimal('spot_sale_price', 10, 2)->nullable()->after('retail_sale_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            //
        });
    }
};
