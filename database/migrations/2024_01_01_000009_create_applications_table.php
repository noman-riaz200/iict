<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id', 20)->unique();
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email');
            $table->string('phone', 20);
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('date_of_birth');
            $table->string('nationality', 100)->default('Bangladeshi');
            $table->text('present_address');
            $table->text('permanent_address');
            $table->decimal('ssc_gpa', 4, 2)->nullable();
            $table->decimal('hsc_gpa', 4, 2)->nullable();
            $table->string('board_ssc', 100)->nullable();
            $table->string('board_hsc', 100)->nullable();
            $table->year('year_ssc')->nullable();
            $table->year('year_hsc')->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'accepted', 'rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
