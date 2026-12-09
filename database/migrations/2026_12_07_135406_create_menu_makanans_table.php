
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_makanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('gambar')->nullable();
            $table->text('komposisi')->nullable();
            $table->integer('kalori')->default(0);
            $table->decimal('harga', 12, 2)->default(0);
            $table->date('tanggal_menu')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_makanans');
    }
};
