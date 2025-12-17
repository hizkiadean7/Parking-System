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
    Schema::create('parking_transactions', function (Blueprint $table) {
        $table->id();
        $table->string('license_plate'); // Mencatat Nomor Polisi 
        $table->string('unique_code')->unique(); // Kode Unik Wajib 
        $table->dateTime('entry_time'); // Waktu Masuk 
        $table->dateTime('exit_time')->nullable(); // Waktu Keluar (Boleh kosong saat baru masuk)
        $table->integer('cost')->default(0); // Biaya Parkir
        $table->enum('status', ['parked', 'out'])->default('parked'); // Penanda status kendaraan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_transactions');
    }
};
