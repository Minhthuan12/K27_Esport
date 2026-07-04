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
        Schema::create('thong_so_doi_tuyens', function (Blueprint $table) {
            $table->id();
            $table->integer('id_doi_tuyen');
            $table->integer('id_games');
            $table->string('trang_thai');
            $table->integer('so_tran_thua');
            $table->integer('so_tran_thang');
            $table->integer('so_tran_hoa');
            $table->integer('so_giai_nhat');
            $table->integer('so_giai_nhi');
            $table->integer('so_giai_ba');
            $table->integer('so_giai_thuong');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thong_so_doi_tuyens');
    }
};