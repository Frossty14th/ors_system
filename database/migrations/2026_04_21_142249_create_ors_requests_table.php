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
    Schema::create('ors_requests', function (Blueprint $table) {
        $table->id();
        $table->string('request_no')->unique(); // OCN-2026-000001
        $table->string('patient_name'); // We will force Uppercase and Ñ in code
        $table->string('case_no', 20); 
        $table->enum('module', ['OCN', 'VOID']);
        $table->enum('category', ['HIS', 'MMS', 'FMS', 'PIS']);
        $table->enum('status', ['Draft', 'Verifying', 'Approval', 'Process', 'Done', 'Redo', 'Cancelled'])->default('Draft');
        $table->integer('redo_count')->default(0); // For the 3-strike rule
        $table->foreignId('user_id')->constrained(); // Who created it
        $table->foreignId('target_dept_id')->constrained('departments'); // Who verifies it
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ors_requests');
    }
};
