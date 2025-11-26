<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_order')->constrained('order_laundry', 'id_order');
            $table->date('tanggal_bayar')->useCurrent();
            $table->decimal('total_bayar', 12, 2);
            $table->enum('metode_bayar', ['Tunai', 'Transfer', 'QRIS'])->default('Tunai');
            $table->enum('status_bayar', ['Belum Bayar', 'Sudah Bayar', 'Pending'])->default('Belum Bayar');
            $table->text('bukti_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};