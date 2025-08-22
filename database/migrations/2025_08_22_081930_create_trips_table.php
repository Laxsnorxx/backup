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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // trip name
            $table->unsignedBigInteger('route_id'); // foreign key to routes table
            $table->unsignedBigInteger('vessel_id'); // foreign key to vessels table
            $table->dateTime('departure_time'); // when the trip departs
            $table->string('travel_duration'); // can be string if you store like "3h 30m"
            $table->string('status')->default('scheduled'); // trip status
            $table->timestamps();

            // Optional: add foreign key constraints if you have routes and vessels tables
            // $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
            // $table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
