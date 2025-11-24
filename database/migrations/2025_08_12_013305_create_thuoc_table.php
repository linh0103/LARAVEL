<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('thuoc', function (Blueprint $table) {
            $table->integerIncrements('MaThuoc');
            $table->string('TenThuoc');
            $table->date('NgaySX');
            $table->string('NhomDuongTinh');
            $table->text('MoTa');
            $table->unsignedInteger('MaLoaiThuoc');
            $table->foreign('MaLoaiThuoc')->references('MaLoaiThuoc')->on('loaithuoc')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('thuoc');
    }
};
