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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Patient who booked the appointment (logged in user)
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();

            // Disease/case type added by the admin
            $table->foreignId('doc_case_type_id')->constrained('doc_case_type_models')->cascadeOnDelete();

            // Doctor who accepts the appointment (stays null until accepted)
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();

            // Info the patient filled in the form
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender')->nullable();
            $table->date('preferred_date')->nullable();
            $table->text('message')->nullable();

            $table->string('status')->default('pending'); // pending | accepted

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
