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
        Schema::create('studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->index('patient_id');

            // Identitas study
            $table->string('study_instance_uid')->unique(); // (0020,000D)
            $table->string('study_id')->nullable(); // (0020,0010)
            $table->string('accession_number')->nullable(); // (0008,0050)
            $table->string('study_description')->nullable(); // (0008,1030)
            $table->string('modality')->nullable(); // (0008,0060)

            // Waktu akuisisi
            $table->date('study_date')->nullable(); // (0008,0020)
            $table->time('study_time')->nullable(); // (0008,0030)

            // Metadata umum
            $table->string('referring_physician_name')->nullable(); // (0008,0090)
            $table->string('institution_name')->nullable(); // (0008,0080)

            $table->string('performing_physician_name')->nullable(); // (0008,1050)

            // Sistem asal
            $table->string('source')->default('listener'); // listener/manual/api
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            // Retention system
            $table->dateTime('retention_until')->nullable();
            $table->enum('retention_status', ['active', 'archived', 'expired'])->default('active');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studies');
    }
};
