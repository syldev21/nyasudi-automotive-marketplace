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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dealer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('brand');
            $table->string('model');

            $table->unsignedSmallInteger('manufacture_year');

            $table->decimal('price', 15, 2);

            $table->unsignedInteger('mileage')->nullable();

            $table->string('transmission');
            $table->string('fuel_type');

            $table->unsignedInteger('engine_capacity')->nullable();

            $table->string('condition');

            $table->string('location')->nullable();

            $table->text('description')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'sold'
            ])->default('pending');

            $table->timestamps();

            $table->index(['status', 'brand', 'model']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
