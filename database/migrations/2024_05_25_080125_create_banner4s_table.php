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
        Schema::create('banner4s', function (Blueprint $table) {
            $table->id();
            $table->string('bg_color', 7)->default('#0097B2'); // Limiting to 7 chars for hex color
            $table->string('box_color', 7)->default('#ffffff');
            $table->integer('no_of_days')->default(5);
            $table->timestamps();
        });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner4s');

    }
};
