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
        Schema::create('pembinas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->tinyInteger('role')->default(2); // 1-Admin, 2-Pembina, 3-Anggota
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        
        Schema::create('password_reset_token_pbns', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('session_pbns', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('pembina_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pembinas')->onDelete('cascade');
            $table->string('fullname');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('goldar')->nullable();
            $table->string('tb')->nullable();
            $table->string('bb')->nullable();
            $table->string('address')->nullable();
            $table->string('kodpos')->nullable();
            $table->string('dom')->nullable();
            $table->string('agama')->nullable();
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->default('Laki-laki');
            $table->string('images')->nullable();
            $table->string('tlahir')->nullable();
            $table->date('tglahir')->nullable();
            $table->string('namesch1')->nullable();
            $table->string('domsch1')->nullable();
            $table->string('thsch1')->nullable();
            $table->string('namesch2')->nullable();
            $table->string('domsch2')->nullable();
            $table->string('thsch2')->nullable();
            $table->string('nameschfo1')->nullable();
            $table->string('domschfo1')->nullable();
            $table->string('thschfo1')->nullable();
            $table->string('nameschfo2')->nullable();
            $table->string('domschfo2')->nullable();
            $table->string('thschfo2')->nullable();
            $table->timestamps();
        });

        Schema::create('scout_pbns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pembinas')->onDelete('cascade');
            
            $table->string('pbn1')->nullable();
            $table->string('pbn2')->nullable();
            $table->string('pbn3')->nullable();
            $table->string('pbn4')->nullable();
            $table->string('tahunkmd')->nullable();
            $table->string('tahunkml')->nullable();
            $table->string('tahunkpd')->nullable();
            $table->string('tahunkpl')->nullable();
            $table->string('keg1')->nullable();
            $table->string('keg2')->nullable();
            $table->string('keg3')->nullable();
            $table->string('keg4')->nullable();
            $table->string('keg5')->nullable();
            $table->string('tp1')->nullable();
            $table->string('tp2')->nullable();
            $table->string('tp3')->nullable();
            $table->string('tp4')->nullable();
            $table->string('tp5')->nullable();
           
            $table->timestamps();
        });

        Schema::create('fixing_pbns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pembinas')->onDelete('cascade');
            $table->longText('alasan')->nullable();
            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembinas');
        Schema::dropIfExists('pembina_profiles');
        Schema::dropIfExists('scout_pbn');
        Schema::dropIfExists('fixing_pbn');
    }
};
