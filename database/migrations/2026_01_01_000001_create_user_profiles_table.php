<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('business_name', 180)->nullable();
            $table->string('whatsapp_number', 25)->nullable();
            $table->string('avatar_path', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('kecamatan', 100)->nullable()->index();
            $table->string('kabupaten', 100)->default('Kabupaten Pamekasan');
            $table->text('business_description')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
