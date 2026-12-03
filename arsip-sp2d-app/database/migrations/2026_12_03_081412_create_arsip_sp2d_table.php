
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_sp2d', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sp2d')->unique();
            $table->date('tanggal_sp2d');
            $table->string('nomor_spm')->nullable();
            $table->string('nama_opd');
            $table->text('keterangan')->nullable();
            $table->string('file_arsip')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_sp2d');
    }
};
