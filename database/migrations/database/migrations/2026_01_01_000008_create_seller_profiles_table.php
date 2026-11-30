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
        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Identification & Tax Metadata
            $table->enum('id_type', ['National ID', 'Passport'])->default('National ID');
            $table->string('id_number');
            $table->string('kra_pin');
            
            // Secure Private Storage Paths
            $table->string('id_document_path');
            $table->string('kra_cert_path');
            
            // Verification State
            $table->enum('kyc_status', ['Pending', 'Verified', 'Rejected'])->default('Pending');
            $table->text('kyc_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_profiles');
    }
};