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
        // 1. Tabel AKUN
        Schema::create('akun', function (Blueprint $table) {
            $table->increments('id_akun');
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->string('role', 20); // siswa, guru, admin_yayasan, admin_mi, admin_mts, admin_ma
            $table->string('status', 20)->default('aktif'); // aktif, nonaktif
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Tabel YAYASAN
        Schema::create('yayasan', function (Blueprint $table) {
            $table->increments('id_yayasan');
            $table->string('nama_yayasan', 100);
            $table->text('alamat');
            $table->string('email', 100);
            $table->string('no_telepon', 100);
            $table->text('deskripsi');
            $table->timestamps();
        });

        // 3. Tabel UNIT_PENDIDIKAN
        Schema::create('unit_pendidikan', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->unsignedInteger('id_yayasan');
            $table->string('nama_unit', 20); // MI, MTs, MA
            $table->text('alamat_unit');
            $table->timestamps();

            $table->foreign('id_yayasan')->references('id_yayasan')->on('yayasan')->onDelete('cascade');
        });

        // 4. Tabel ADMIN
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->unsignedInteger('id_unit')->nullable()->unique();
            $table->unsignedInteger('id_akun')->nullable();
            $table->string('nama_admin', 100);
            $table->string('email', 100);
            $table->string('no_hp', 15);
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('unit_pendidikan')->onDelete('set null');
            $table->foreign('id_akun')->references('id_akun')->on('akun')->onDelete('cascade');
        });

        // 5. Tabel GURU
        Schema::create('guru', function (Blueprint $table) {
            $table->increments('id_guru');
            $table->unsignedInteger('id_unit')->nullable();
            $table->unsignedInteger('id_akun')->nullable();
            $table->string('NIP', 30)->unique();
            $table->string('nama_guru', 100);
            $table->string('email', 100);
            $table->string('no_hp', 15);
            $table->text('alamat');
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('unit_pendidikan')->onDelete('set null');
            $table->foreign('id_akun')->references('id_akun')->on('akun')->onDelete('cascade');
        });

        // 6. Tabel SISWA
        Schema::create('siswa', function (Blueprint $table) {
            $table->increments('id_siswa');
            $table->unsignedInteger('id_unit');
            $table->unsignedInteger('id_akun')->nullable();
            $table->string('NIS', 20)->unique();
            $table->string('NISN', 20)->unique();
            $table->string('NIK', 20);
            $table->string('nama_siswa', 100);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 20);
            $table->string('agama', 20);
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->string('foto', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_unit')->references('id_unit')->on('unit_pendidikan')->onDelete('cascade');
            $table->foreign('id_akun')->references('id_akun')->on('akun')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('unit_pendidikan');
        Schema::dropIfExists('yayasan');
        Schema::dropIfExists('akun');
    }
};
