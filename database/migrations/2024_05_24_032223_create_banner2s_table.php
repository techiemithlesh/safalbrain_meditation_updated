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
        Schema::create('banner2s', function (Blueprint $table) {
            $table->id();
            $table->string('bg_color', 7)->default('#000');
            $table->string('top_heading_bg_color', 7)->default('#404040');
            $table->string('top_heading_txt_color', 7)->default('#D6742E');
            $table->longText('top_heading_txt')->default('For Our Bangali People in Bangali Tongue');
            $table->longText('top_sub_heading')->default('Your life your decision');
            $table->date('workshop_start_date')->nullable();
            $table->date('workshop_end_date')->nullable();
            $table->time('workshop_start_time')->nullable();
            $table->time('workshop_end_time')->nullable();
            $table->integer('no_of_days');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner2s');
    }
};
