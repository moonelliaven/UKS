
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswas')
                ->cascadeOnDelete();

            $table->timestamp('tanggal_keluhan');
            $table->text('keluhan');

            $table->timestamps();
        });

        Schema::create('detail_kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kunjungan_id')
                ->constrained('kunjungans')
                ->cascadeOnDelete();
            $table->foreignId('obat_id')
                ->constrained('obats')
                ->cascadeOnDelete();
            $table->integer('jumlah_obat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_kunjungans');
        Schema::dropIfExists('kunjungans');
    }
};
