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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // DICOM core 
            $table->string('patient_id')->unique(); // (0010,0020)
            $table->string('name_dicom')->nullable(); // (0010,0010)
            $table->string('other_patient_ids')->nullable(); // (0010,1000)
            $table->string('other_patient_names')->nullable(); // (0010,1001)
            $table->text('address')->nullable(); // (0010,1040)
            $table->date('birth_date')->nullable(); // (0010,0030)
            $table->enum('gender', ['M', 'F', 'O'])->nullable(); // (0010,0040)
            $table->text('patient_comments')->nullable(); // (0010,4000)

            // Integrasi FHIR (optional untuk SatuSehat)
            $table->string('fhir_patient_id')->nullable()->index();

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_dicoms');
    }
};
