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
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            
            // Core Land Identification & Geolocation
            $table->string('parcel_number')->unique(); // Unique index prevents duplicate LR land fraud
            $table->string('title');
            $table->string('county');
            $table->text('location_description');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('size_acres', 8, 2);
            $table->decimal('price', 12, 2);
            $table->text('description');

            // Legal & Statutory Classification (Kenya Land Due Diligence)
            $table->enum('ownership_type', ['Individual', 'Matrimonial', 'Corporate', 'Estate/Inherited'])->default('Individual');
            $table->enum('tenure_type', ['Freehold', 'Leasehold'])->default('Freehold');
            $table->string('ardhisasa_parcel_id')->nullable()->unique();
            $table->enum('zoning_type', ['Agricultural', 'Residential', 'Commercial', 'Industrial', 'Mixed Use'])->default('Residential');
            
            // Boundary & Access Checks
            $table->boolean('has_beacons_confirmed')->default(false);
            $table->boolean('has_public_road_access')->default(true);
            $table->boolean('has_active_encumbrances')->default(false);

            // Audit Workflow State Machine
            $table->enum('status', ['Pending', 'Approved', 'Returned', 'Rejected'])->default('Pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();
            
            $table->softDeletes(); // Preserves audit history if listing is purged
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};