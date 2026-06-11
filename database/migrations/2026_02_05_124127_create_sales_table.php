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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medicine_id')->constrained()->onDelete('cascade');
        $table->integer('quantity'); // Satılan miktar [cite: 7]
        $table->decimal('sale_price', 15, 2); // Satış fiyatı
        $table->decimal('profit', 15, 2); // Kâr miktarı [cite: 8]
        $table->decimal('profit_margin_percentage', 5, 2); // Kâr yüzdesi [cite: 8]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
