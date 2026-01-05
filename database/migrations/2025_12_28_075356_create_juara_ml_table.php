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
        Schema::create('juara_ml', function (Blueprint $tb) {
            $tb->id();
            $tb->string('nama_tim');
            $tb->string('nama_turnamen');
            $tb->year('tahun');
            $tb->string('juara');
            $tb->bigInteger('hadiah');
            $tb->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juara_ml');
    }
};
