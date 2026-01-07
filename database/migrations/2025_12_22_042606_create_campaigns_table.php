php artisan storage:link<?php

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
    Schema::create('campaigns', function (Blueprint $table) {
        $table->id();
        $table->string('name');           // Nama frame (misal: "Bunga Pink") [cite: 65]
        $table->string('image_path');     // Lokasi file PNG transparan di storage [cite: 15, 95]
        $table->text('description')->nullable(); // Deskripsi kampanye [cite: 65]
        $table->boolean('status')->default(true); // Status aktif/tidaknya frame [cite: 65]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
