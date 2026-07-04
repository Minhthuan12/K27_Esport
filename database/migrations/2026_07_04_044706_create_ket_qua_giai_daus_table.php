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
        Schema::create('ket_qua_giai_daus', function (Blueprint $table) {
            $table->id();
            $table->integer('id_giai_dau');
            $table->integer('id_doi_tuyen');
            $table->integer('id_giai_thuong');
            $table->integer('hang');
            $table->integer('diem_tong');
            $table->string('trang_thai');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ket_qua_giai_daus');
    }
};