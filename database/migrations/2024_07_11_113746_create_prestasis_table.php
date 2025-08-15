<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->string('kegiatan');
            $table->unsignedBigInteger('user_id'); // Tambahkan kolom user_profile_id
            $table->date('tanggalkeg');
            $table->string('tempatkeg');
            $table->string('tingkat');
            $table->string('tahunkeg');
            $table->string('juara');
            $table->string('kategori');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
