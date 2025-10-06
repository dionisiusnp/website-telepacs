<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_id')->constrained('studies')->onDelete('cascade');
            $table->index('study_id');

            // Identitas DICOM
            $table->string('series_instance_uid')->unique(); // (0020,000E)
            $table->integer('series_number')->nullable(); // (0020,0011)
            $table->string('frame_of_reference_uid')->nullable(); // (0020,0052)
            $table->string('modality')->nullable(); // (0008,0060)
            $table->string('series_description')->nullable(); // (0008,103E)
            $table->string('body_part_examined')->nullable(); // (0018,0015)
            $table->string('laterality')->nullable(); // (0020,0060)

            // Metadata perangkat
            $table->string('manufacturer')->nullable(); // (0008,0070)
            $table->string('manufacturer_model_name')->nullable(); // (0008,1090)
            $table->string('station_name')->nullable(); // (0008,1010)
            $table->string('protocol_name')->nullable(); // (0018,1030)
            $table->string('performed_procedure_step_description')->nullable(); // (0040,0254)

            // Tanggal/waktu akuisisi
            $table->string('series_date')->nullable(); // (0008,0021)
            $table->string('series_time')->nullable(); // (0008,0031)

            // Agregat opsional
            $table->integer('instance_count')->default(0);
            $table->boolean('is_multiframe')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};
