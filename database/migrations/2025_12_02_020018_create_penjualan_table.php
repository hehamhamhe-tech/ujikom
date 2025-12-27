<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('PenjualanID');
            $table->unsignedBigInteger('PelangganID')->nullable();
            $table->date('TanggalPenjualan');
            $table->decimal('TotalHarga', 10, 2);
            $table->integer('PelangganDiskon')->default(0);
            $table->timestamps();

            $table->foreign('PelangganID')
                  ->references('PelangganID')
                  ->on('pelanggan')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
