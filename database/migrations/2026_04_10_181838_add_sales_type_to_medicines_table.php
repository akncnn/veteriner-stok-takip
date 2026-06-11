<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            // perakende veya spot değerlerini alabilen bir sütun (varsayılan: perakende)
            $table->enum('sales_type', ['perakende', 'spot'])->default('perakende')->after('critical_stock');
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn('sales_type');
        });
    }
};