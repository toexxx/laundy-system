<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('status_order', function (Blueprint $table) {
            $table->id('id_status');
            
            // PERBAIKAN: Hapus foreign key constraint sementara
            $table->unsignedBigInteger('id_order'); // PAKAI INI DULU
            
            $table->enum('status', ['Diterima', 'Dicuci', 'Setrika', 'Selesai', 'Diambil'])->default('Diterima');
            $table->timestamp('waktu_update')->useCurrent();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('status_order');
    }
};