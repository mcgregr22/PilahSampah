<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_items', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('category');            // plastik|kertas|kaca|logam|residu|b3
            $t->boolean('needs_washing')->default(false);
            $t->text('instruction');            // langkah singkat
            $t->text('note')->nullable();
            $t->string('source')->nullable();   // sumber panduan (WAJIB diisi sebelum dipakai nyata)
            $t->string('yolo_class')->nullable(); // nama kelas pada model YOLO
            $t->string('keywords')->nullable(); // kata kunci pencarian, pisahkan koma
            $t->timestamps();
        });

        Schema::create('drop_points', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('address');
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->string('accepts');              // daftar slug kategori, pisahkan koma
            $t->string('hours')->nullable();
            $t->string('contact')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->date('verified_at')->nullable();
            $t->timestamps();
        });

        Schema::create('quiz_attempts', function (Blueprint $t) {
            $t->id();
            $t->string('participant_id')->index();
            $t->string('phase');                // before|after
            $t->unsignedTinyInteger('score');
            $t->unsignedTinyInteger('total');
            $t->json('answers');
            $t->timestamps();
            $t->unique(['participant_id', 'phase']);
        });

        Schema::create('scan_logs', function (Blueprint $t) {
            $t->id();
            $t->string('participant_id')->nullable()->index();
            $t->string('predicted_class')->nullable();
            $t->float('confidence')->nullable();
            $t->foreignId('predicted_item_id')->nullable();
            $t->foreignId('final_item_id')->nullable();
            $t->boolean('was_correct')->nullable();  // diisi dari tombol Benar/Salah
            $t->unsignedInteger('latency_ms')->nullable();
            $t->timestamps();
        });

        Schema::create('search_logs', function (Blueprint $t) {
            $t->id();
            $t->string('participant_id')->nullable();
            $t->string('query');
            $t->unsignedInteger('results_count');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['search_logs', 'scan_logs', 'quiz_attempts', 'drop_points', 'waste_items'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
