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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->tinyInteger('role')->default(3); // 1-Admin, 2-Pembina, 3-Anggota
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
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

        Schema::create('parent_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('namef')->nullable();
            $table->string('emailf')->nullable();
            $table->string('goldarf')->nullable();
            $table->text('addressf')->nullable();
            $table->string('phonef')->nullable();
            $table->string('kodposf')->nullable();
            $table->string('domf')->nullable();
            $table->string('agamaf')->nullable();
            $table->string('tlahirf')->nullable();
            $table->date('tglahirf')->nullable();
            $table->string('nameschf1')->nullable();
            $table->string('domschf1')->nullable();
            $table->string('thschf1')->nullable();
            $table->string('nameschf2')->nullable();
            $table->string('domschf2')->nullable();
            $table->string('thschf2')->nullable();
            $table->string('namem')->nullable();
            $table->string('emailm')->nullable();
            $table->string('goldarm')->nullable();
            $table->text('addressm')->nullable();
            $table->string('phonem')->nullable();
            $table->string('kodposm')->nullable();
            $table->string('domm')->nullable();
            $table->string('agamam')->nullable();
            $table->string('tlahirm')->nullable();
            $table->date('tglahirm')->nullable();
            $table->string('nameschm1')->nullable();
            $table->string('domschm1')->nullable();
            $table->string('thschm1')->nullable();
            $table->string('nameschm2')->nullable();
            $table->string('domschm2')->nullable();
            $table->string('thschm2')->nullable();
            $table->timestamps();
        });

        Schema::create('scout_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('siaga_cb1')->nullable();
            $table->string('siaga_cb2')->nullable();
            $table->string('siaga_cb3')->nullable();
            $table->string('siaga_cb4')->nullable();
            $table->string('tahunM')->nullable();
            $table->string('tahunB')->nullable();
            $table->string('tahunT')->nullable();
            $table->string('tahunG')->nullable();
            $table->string('jumlahM')->nullable();
            $table->string('jumlahB')->nullable();
            $table->string('jumlahT')->nullable();
            $table->string('jumlah')->nullable();
            $table->string('tkkM')->nullable();
            $table->string('tkkB')->nullable();
            $table->string('tkkT')->nullable();
            $table->string('keg1')->nullable();
            $table->string('keg2')->nullable();
            $table->string('keg3')->nullable();
            $table->string('keg4')->nullable();
            $table->string('keg5')->nullable();
            $table->string('penggalang_cb1')->nullable();
            $table->string('penggalang_cb2')->nullable();
            $table->string('penggalang_cb3')->nullable();
            $table->string('penggalang_cb4')->nullable();
            $table->string('tahunRM')->nullable();
            $table->string('tahunRK')->nullable();
            $table->string('tahunTR')->nullable();
            $table->string('tahunpG')->nullable();
            $table->string('jumlahRM')->nullable();
            $table->string('jumlahRK')->nullable();
            $table->string('jumlahTR')->nullable();
            $table->string('jumlahG')->nullable();
            $table->string('tkkRM')->nullable();
            $table->string('tkkRK')->nullable();
            $table->string('tkkTR')->nullable();
            $table->string('kegp1')->nullable();
            $table->string('kegp2')->nullable();
            $table->string('kegp3')->nullable();
            $table->string('kegp4')->nullable();
            $table->string('kegp5')->nullable();
            $table->timestamps();
        });

        Schema::create('fixing_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('alasan')->nullable();
            $table->string('tahun_masuk')->nullable();
            $table->string('kelas')->nullable();
            $table->string('Tingkatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixing_profiles');
        Schema::dropIfExists('scout_profiles');
        Schema::dropIfExists('parent_details');
        Schema::dropIfExists('user_profiles');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
