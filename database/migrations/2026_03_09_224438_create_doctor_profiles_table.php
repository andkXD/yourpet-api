<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id('id_doctor');
            $table->foreignId('id_user')->constrained('users', 'id')->onDelete('cascade');
            $table->string('specialization', 100)->nullable();
            $table->integer('experience_years')->nullable();
            $table->text('clinic_address')->nullable();
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->text('bio')->nullable();
            $table->decimal('consultation_fee', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};