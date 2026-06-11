<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // Mevcut stok sütunundan hemen sonra kritik_stok sütununu ekler (varsayılan 10)
            $table->integer('critical_stock')->default(10)->after('stock_quantity'); 
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn('critical_stock');
        });
    }
};