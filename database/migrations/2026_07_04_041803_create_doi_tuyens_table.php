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
        Schema::create('doi_tuyens', function (Blueprint $table) {
            $table->id();
            $table->integer('id_nguoi_dung');
            $table->string('ten_doi_tuyen');
            $table->string('ten_viet_tat');
            $table->string('logo')->nullable();
            $table->text('mo_ta')->nullable();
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
        Schema::dropIfExists('doi_tuyens');
    }
};