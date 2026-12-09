
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyalurans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_distribusi_id')->constrained('jadwal_distribusis')->cascadeOnDelete();
            $table->integer('jumlah_disalurkan');
            $table->date('tanggal_penyaluran');
            $table->time('jam_penyaluran')->nullable();
            $table->string('petugas')->nullable();
            $table->string('status')->default('Dalam Proses');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyalurans');
    }
};
