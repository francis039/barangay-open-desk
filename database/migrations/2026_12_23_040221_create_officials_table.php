<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('officials')->insert([
            [
                'name' => 'Official Name',
                'position' => 'Punong Barangay',
                'image' => 'images/officials/pro1.jpg',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Official Name',
                'position' => 'Barangay Kagawad',
                'image' => 'images/officials/pro2.jpg',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Official Name',
                'position' => 'Barangay Kagawad',
                'image' => 'images/officials/pro3.jpg',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'Official Name',
                'position' => 'Barangay Kagawad',
                'image' => 'images/officials/pro4.jpg',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
