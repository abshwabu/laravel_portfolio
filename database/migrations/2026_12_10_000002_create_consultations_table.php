<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->date('booking_date');
            $table->string('time_slot', 32);
            $table->string('timezone', 64)->default('Africa/Addis_Ababa');
            $table->string('topic')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 32)->default('pending');
            $table->timestamps();

            $table->unique(['booking_date', 'time_slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
