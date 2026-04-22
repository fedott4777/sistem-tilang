<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('violations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nama_pelanggar');
        $table->string('nik', 16);
        $table->string('no_polisi');
        $table->enum('jenis_kendaraan', ['motor', 'mobil']);
        $table->enum('jenis_pelanggaran', ['tidak_pakai_helm', 'helm_tidak_standar']);
        $table->date('tanggal_kejadian');
        $table->string('lokasi');
        $table->string('foto_bukti')->nullable();
        $table->integer('denda')->default(0);
        $table->enum('status', ['proses', 'lunas', 'banding'])->default('proses');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};
