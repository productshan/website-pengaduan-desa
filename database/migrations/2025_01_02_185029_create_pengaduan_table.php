<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('masyarakat_id'); // ID masyarakat yang mengajukan pengaduan
            $table->text('deskripsi'); // Deskripsi pengaduan
            $table->enum('status', ['pending', 'proses', 'selesai'])->default('pending'); // Status pengaduan
            $table->timestamps();

            // Menambahkan foreign key untuk relasi dengan tabel masyarakat
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pengaduans');
    }
};
