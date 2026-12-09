
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_distribusis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekolah_id')->constrained('sekolahs')->cascadeOnDelete();
            $table->foreignId('menu_makanan_id')->constrained('menu_makanans')->cascadeOnDelete();
            $table->date('tanggal_distribusi');
            $table->time('jam_distribusi')->nullable();
            $table->integer('jumlah_porsi');
            $table->string('status')->default('Terjadwal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_distribusis');
    }
};
