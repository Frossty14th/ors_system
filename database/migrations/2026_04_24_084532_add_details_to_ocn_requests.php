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
        Schema::table('ocn_requests', function (Blueprint $table) {
            $table->string('document_no')->nullable();
            $table->text('items_list')->nullable(); // For Item & Quantity
            $table->timestamp('verified_at')->nullable(); // Time when verifier checked
            $table->timestamp('approved_at')->nullable(); // Time when approved
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ocn_requests', function (Blueprint $table) {
            //
        });
    }
};
