<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('sales', function (Blueprint $table) {
        // Önce sütunu nullable (boş olabilir) olarak oluşturuyoruz
        $table->foreignId('user_id')->nullable()->after('id')->constrained();
    });

    // Mevcut tüm satışları 1 numaralı kullanıcıya (sana) ata
    DB::table('sales')->whereNull('user_id')->update(['user_id' => 1]);

    Schema::table('sales', function (Blueprint $table) {
        // Artık boş kayıt kalmadığına göre sütunu zorunlu hale getirebiliriz
        $table->foreignId('user_id')->nullable(false)->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            //
        });
    }
};
