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
        if (! Schema::hasColumn('document_requests', 'document_type')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->string('document_type')->nullable();
            });
        }

        if (! Schema::hasColumn('document_requests', 'purpose')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->text('purpose')->nullable();
            });
        }

        if (! Schema::hasColumn('document_requests', 'status')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->string('status')->default('Pending');
            });
        }

        if (! Schema::hasColumn('document_requests', 'admin_remarks')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->text('admin_remarks')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // These columns are part of the canonical document_requests schema.
    }
};
