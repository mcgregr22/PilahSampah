<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waste_items', function (Blueprint $table): void {
            $table->string('bin_type', 40)->nullable()->after('category');
            $table->string('bin_color', 20)->nullable()->after('bin_type');
            $table->string('bin_label')->nullable()->after('bin_color');
            $table->text('disposal_note')->nullable()->after('bin_label');
            $table->index('yolo_class');
        });

        Schema::table('scan_logs', function (Blueprint $table): void {
            $table->string('scan_status', 32)->nullable()->after('was_correct')->index();
            $table->json('detections')->nullable()->after('scan_status');
        });
    }

    public function down(): void
    {
        Schema::table('waste_items', function (Blueprint $table): void {
            $table->dropIndex(['yolo_class']);
            $table->dropColumn(['bin_type', 'bin_color', 'bin_label', 'disposal_note']);
        });

        Schema::table('scan_logs', function (Blueprint $table): void {
            $table->dropIndex(['scan_status']);
            $table->dropColumn(['scan_status', 'detections']);
        });
    }
};
