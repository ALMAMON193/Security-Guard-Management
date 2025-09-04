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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('company_name');
            $table->text('client_contact');
            $table->string('client_email');
            //tex of quote
            $table->string('area_of_operation')->nullable();
            $table->decimal('lat', 20, 7)->nullable();
            $table->decimal('lng', 20, 7)->nullable();

            $table->decimal('quote_amount', 10, 2)->default(0);
            $table->decimal('quote_tax', 5, 2)->default(0);
            $table->decimal('quote_total', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
