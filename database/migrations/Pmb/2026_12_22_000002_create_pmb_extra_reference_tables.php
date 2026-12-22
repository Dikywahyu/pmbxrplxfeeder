<?php

use Database\Seeders\PmbReferenceDataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('jenjang_pendidikans')) {
            Schema::create('jenjang_pendidikans', function (Blueprint $table) {
                $table->id();
                $table->string('id_jenjang_didik', 10)->unique()->nullable();
                $table->string('nama_jenjang_didik', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pekerjaans')) {
            Schema::create('pekerjaans', function (Blueprint $table) {
                $table->id();
                $table->string('id_pekerjaan', 15)->unique()->nullable();
                $table->string('nama_pekerjaan', 255)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('negaras')) {
            Schema::create('negaras', function (Blueprint $table) {
                $table->id();
                $table->string('id_negara', 5)->unique()->nullable();
                $table->string('nama_negara', 100)->nullable();
                $table->timestamps();
            });
        }

        (new PmbReferenceDataSeeder())->seedExtraReferences();
    }

    public function down(): void
    {
        Schema::dropIfExists('negaras');
        Schema::dropIfExists('pekerjaans');
        Schema::dropIfExists('jenjang_pendidikans');
    }
};
