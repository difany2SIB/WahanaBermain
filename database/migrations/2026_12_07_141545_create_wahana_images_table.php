<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wahana_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wahana_id')
                ->constrained('wahanas')
                ->onDelete('cascade');

            $table->string('image_path');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wahana_images');
    }
};