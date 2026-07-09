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
        Schema::create('positions', function (Blueprint $table) {
    $table->id();

    $table->foreignId('poll_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->string('name');
    $table->unsignedInteger('max_votes')->default(1);
    $table->unsignedInteger('display_order')->default(1);

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
