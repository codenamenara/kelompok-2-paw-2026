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
        Schema::create('menus', function (Blueprint $table) {
            $table->id('id_menus');
            $table->string('nama_menus');
            $table->enum('kategori_menus', ['food', 'beverage', 'dessert']);
            $table->unsignedInteger('harga_menus');
            $table->unsignedInteger('stok_menus')->default(0);
            $table->string('foto_menus')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
