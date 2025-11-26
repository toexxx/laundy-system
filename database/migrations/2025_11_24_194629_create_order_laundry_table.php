<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('order_laundry', function (Blueprint $table) {
        $table->id('id_order');
        
        // PERBAIKAN: Hapus foreign key constraint sementara
        $table->unsignedBigInteger('id_pelanggan'); // PAKAI INI DULU
        
        $table->string('no_order', 20)->unique();
        $table->date('tanggal_masuk');
        $table->date('tanggal_selesai');
        $table->enum('jenis_laundry', ['reguler', 'express', 'kilat']);
        $table->decimal('berat', 5, 2);
        $table->decimal('total_harga', 10, 2);
        $table->enum('status', ['pending', 'dicuci', 'disetrika', 'selesai', 'diambil']);
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('order_laundry');
    }
};