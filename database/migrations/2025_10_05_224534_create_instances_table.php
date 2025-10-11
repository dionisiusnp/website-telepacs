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
        Schema::create('instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('series_id')->constrained('series')->onDelete('cascade');
            $table->index('series_id');

            // Identitas instance
            $table->string('sop_instance_uid')->unique(); // (0008,0018)
            $table->string('sop_class_uid')->nullable();  // (0008,0016)
            $table->integer('instance_number')->nullable(); // (0020,0013)
            $table->string('frame_of_reference_uid')->nullable(); // (0020,0052)

            // Spatial metadata
            $table->json('image_position_patient')->nullable(); // (0020,0032)
            $table->json('image_orientation_patient')->nullable(); // (0020,0037)
            $table->string('slice_location')->nullable(); // (0020,1041)
            $table->json('pixel_spacing')->nullable(); // (0028,0030)
            $table->float('slice_thickness')->nullable(); // (0018,0050)

            // Image characteristics
            $table->integer('rows')->nullable(); // (0028,0010)
            $table->integer('columns')->nullable(); // (0028,0011)
            $table->integer('samples_per_pixel')->nullable(); // (0028,0002)
            $table->integer('number_of_frames')->default(1); // (0028,0008)
            $table->boolean('is_multiframe')->default(false);
            $table->integer('bits_allocated')->nullable(); // (0028,0100)
            $table->integer('bits_stored')->nullable(); // (0028,0101)
            $table->integer('high_bit')->nullable(); // (0028,0102)
            $table->string('photometric_interpretation')->nullable(); // (0028,0004)
            $table->string('image_type')->nullable(); // (0008,0008)

            // Storage
            $table->string('file_path')->nullable(); // bisa file atau folder
            $table->boolean('is_folder')->default(false);
            $table->json('metadata')->nullable(); // tag tambahan

            // Post-process tracking
            $table->boolean('converted')->default(false);
            $table->string('converted_path')->nullable();
            $table->integer('compression_ratio')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instances');
    }
};
