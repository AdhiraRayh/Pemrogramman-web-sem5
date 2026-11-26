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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['anime', 'manga', 'light_novel']);
            $table->json('genres')->nullable();
            $table->decimal('score', 3, 1)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedInteger('total_units')->nullable(); // episode / chapter / volume
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
