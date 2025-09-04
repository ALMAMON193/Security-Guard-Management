<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quote_builders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quote_id');
            $table->string('service_type');
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('guard_grade');
            $table->enum('quote_status', ['pending', 'approved', 'rejected', 'accepted', 'declined', 'modified'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_builders');
    }
};
