<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_profiles', function (Blueprint $table) {
            $table->string('str_document')->nullable()->after('bio');
            $table->string('ktp_document')->nullable()->after('str_document');
            $table->string('verification_status')->default('pending')->after('ktp_document');
        });
    }

    public function down(): void
    {
        Schema::table('doctor_profiles', function (Blueprint $table) {
            $table->dropColumn(['str_document', 'ktp_document', 'verification_status']);
        });
    }
};
