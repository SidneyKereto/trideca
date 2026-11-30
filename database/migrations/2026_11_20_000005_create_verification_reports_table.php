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
        Schema::create('verification_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parcel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('officer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('decision', ['Approved', 'Returned', 'Rejected']);
            $table->text('comments');
            $table->string('surveyor_registration_number')->nullable();
            $table->json('audit_checklist')->nullable(); // Stores statutory legal & physical verification checks
            $table->softDeletes(); // Preserves historical verification log even if listings are soft-deleted
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verification_reports');
    }
};