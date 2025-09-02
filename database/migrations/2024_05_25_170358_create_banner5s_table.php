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
        Schema::create('banner5s', function (Blueprint $table) {
            $table->id();
            $table->string('bg_color')->default('#0097B2');
            $table->string('box_bg_color')->default('#404040');
            $table->string('box_txt_color')->default('#404040');
            $table->string('desc_txt_color');
            $table->text('desc1')->nullable();
            $table->longText('desc2')->nullable();
            $table->longText('desc3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner5s');
    }
};
