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
        Schema::create('pemerintahan_desa', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Nama pejabat
            $table->string('jabatan'); // Jabatan pejabat desa
            $table->string('gambar')->nullable(); // Foto pejabat desa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pemerintahan_desa');
    }
};
