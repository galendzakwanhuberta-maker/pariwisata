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
    Schema::table('destinasi', function (Blueprint $table) {
        $table->enum('kategori', ['Alam', 'Budaya', 'Buatan'])
              ->default('Alam')
              ->after('harga_tiket');
    });
}

public function down(): void
{
    Schema::table('destinasi', function (Blueprint $table) {
        $table->dropColumn('kategori');
    });
}
};
