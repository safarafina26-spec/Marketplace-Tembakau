<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 180)->index();
            $table->string('slug', 200)->unique();
            $table->string('tobacco_type', 100)->index();
            $table->string('variety', 100)->nullable();
            $table->string('grade', 50)->index();
            $table->decimal('weight', 10, 2);
            $table->enum('weight_unit', ['kg', 'kuintal', 'ton'])->default('kg');
            $table->decimal('initial_price', 15, 2);
            $table->decimal('stock', 12, 2);
            $table->string('origin_kecamatan', 100)->index();
            $table->string('origin_location', 200);
            $table->text('description');
            $table->enum('status', ['draft', 'active', 'sold_out', 'archived'])->default('active')->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
