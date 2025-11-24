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
        Schema::create('theses', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->foreignId('student_id')->constrained('sinhviens')->onDelete('cascade');
            $table->string('program', 255);
            $table->string('supervisor', 100);
            $table->text('abstract');
            $table->date('submission_date')->nullable();
            $table->date('defense_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('theses');
    }
};
