<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bersihkan tabel draf awal jika sudah terpasang sebelumnya.
        Schema::dropIfExists('waste_items');
        Schema::dropIfExists('drop_points');

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('characteristics')->nullable();
            $table->string('image')->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('color', 20)->default('#047857');
            $table->string('ink', 20)->default('#ffffff');
            $table->string('bin_type', 40)->default('residu');
            $table->string('bin_label')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('wastes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name')->index();
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('characteristics');
            $table->boolean('recyclable')->default(false)->index();
            $table->text('preparation_guide');
            $table->text('processing_guide');
            $table->string('image')->nullable();
            $table->string('material_type', 40)->nullable()->index();
            $table->string('bin_type', 40)->nullable()->index();
            $table->string('bin_color', 20)->nullable();
            $table->string('bin_label')->nullable();
            $table->text('disposal_note')->nullable();
            $table->boolean('needs_washing')->default(false);
            $table->text('note')->nullable();
            $table->string('source')->nullable();
            $table->string('yolo_class')->nullable()->index();
            $table->string('keywords')->nullable();
            $table->timestamps();
        });

        Schema::create('guides', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('waste_id')->nullable()->constrained('wastes')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('materials')->nullable();
            $table->json('steps');
            $table->text('safety_tips')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->index();
            $table->string('slug')->unique();
            $table->string('facility_type', 40)->index();
            $table->string('address');
            $table->string('city', 100)->index();
            $table->string('province', 100)->index();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('operating_hours')->nullable();
            $table->text('description')->nullable();
            $table->string('verification_status', 30)->default('demo')->index();
            $table->date('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('location_waste', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->foreignId('waste_id')->constrained('wastes')->cascadeOnDelete();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['location_id', 'waste_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('location_waste');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('wastes');
        Schema::dropIfExists('categories');
    }
};
