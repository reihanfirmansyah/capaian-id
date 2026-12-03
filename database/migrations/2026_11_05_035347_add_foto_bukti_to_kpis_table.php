<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpis', function (Blueprint $table) {
            // Kolom foto_bukti dibuat nullable() agar opsional (boleh kosong)
            $table->string('foto_bukti')->nullable()->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('kpis', function (Blueprint $table) {
            $table->dropColumn('foto_bukti');
        });
    }
};