
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();

            // Personal Information
            $table->string('full_name');
            $table->date('birth_date');
            $table->enum('sex', ['Male', 'Female']);
            $table->text('address');

            // Contact Information
            $table->string('contact_number', 20);
            $table->string('email')->unique();

            // Account Information
            $table->string('password');

            // Registration Status
            $table->string('status')->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
