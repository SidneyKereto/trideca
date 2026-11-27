<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users');
            $table->string('parcel_number', 50)->unique();
            $table->string('title', 150);
            $table->string('county', 50);
            $table->string('location_description', 255);
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->decimal('size_acres', 10, 2);
            $table->decimal('price', 15, 2);
            $table->text('description')->nullable();
            $table->string('status', 15)->default('Pending');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};
