<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no', 50)->unique();
            $table->enum('type', ['OCN', 'VOID']);
            $table->string('source_system', 50)->default('HIS');

            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('verifier_department_id')->nullable()->constrained('departments')->nullOnDelete();

            $table->enum('status', [
                'MY_REQUEST',
                'VERIFYING',
                'APPROVAL',
                'PROCESSING',
                'COMPLETED',
                'CANCELLED',
                'FOR_CORRECTION',
                'CLOSED_MAX_CORRECTION'
            ])->default('MY_REQUEST');

            $table->string('case_no', 20)->nullable();
            $table->string('patient_first', 100)->nullable();
            $table->string('patient_middle', 100)->nullable();
            $table->string('patient_last', 100)->nullable();
            $table->enum('px_category', ['Emergency', 'Outpatient', 'Inpatient'])->nullable();
            $table->string('room_no', 50)->nullable();

            $table->string('charge_by', 255)->nullable();
            $table->foreignId('reason_id')->nullable()->constrained('reasons')->nullOnDelete();

            $table->text('attachment_path')->nullable();
            $table->string('attachment_original_name', 255)->nullable();
            $table->string('attachment_mime', 100)->nullable();
            $table->unsignedBigInteger('attachment_size')->nullable();

            $table->unsignedInteger('correction_count')->default(0);
            $table->boolean('is_reopened')->default(false);
            $table->unsignedInteger('reopen_count')->default(0);
            $table->foreignId('reopened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reopened_at')->nullable();

            $table->boolean('is_cancelled')->default(false);
            $table->text('cancelled_remark')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('type');
            $table->index('department_id');
            $table->index('created_at');
            $table->index(['status', 'created_at']);
            $table->index(['department_id', 'status', 'created_at']);
            $table->index(['source_system', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};