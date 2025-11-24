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
        Schema::create('oto', function (Blueprint $table) {
            $table->integerIncrements('MaOto');
            $table->string('TenOto');
            $table->text('MoTa');
            $table->string('HangSanXuat');
            $table->unsignedInteger('MaLoaiOTo');
            $table->foreign('MaLoaiOTo')->references('MaLoaiOTo')->on('loaioto')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('oto');
    }
};
