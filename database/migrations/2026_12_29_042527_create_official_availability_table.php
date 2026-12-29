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
        Schema::create('official_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('official_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('status', 32);
            $table->text('remarks')->nullable();
            $table->dateTime('expected_return')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_availability');
    }
};
