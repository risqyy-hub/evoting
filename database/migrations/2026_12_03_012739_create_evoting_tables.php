<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) { $table->id(); $table->string('username', 50)->unique(); $table->string('password'); $table->timestamps(); });
        Schema::create('candidates', function (Blueprint $table) { $table->id(); $table->unsignedInteger('nomor_urut')->unique(); $table->string('nama', 100); $table->string('kelas', 30); $table->string('foto')->nullable(); $table->text('visi'); $table->text('misi'); $table->text('program_kerja')->nullable(); $table->timestamps(); });
        Schema::create('voters', function (Blueprint $table) { $table->id(); $table->string('nama', 100); $table->string('kelas', 30)->index(); $table->string('token', 50)->unique(); $table->string('rfid_uid', 100)->nullable()->unique(); $table->boolean('status_memilih')->default(false); $table->timestamps(); });
        Schema::create('votes', function (Blueprint $table) { $table->id(); $table->foreignId('voter_id')->unique()->constrained('voters')->restrictOnDelete(); $table->foreignId('candidate_id')->constrained('candidates')->restrictOnDelete(); $table->timestamp('created_at')->useCurrent(); });
        Schema::create('settings', function (Blueprint $table) { $table->id(); $table->enum('status_pemilihan', ['dibuka', 'ditutup'])->default('ditutup'); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('votes'); Schema::dropIfExists('settings'); Schema::dropIfExists('voters'); Schema::dropIfExists('candidates'); Schema::dropIfExists('admins'); }
};
