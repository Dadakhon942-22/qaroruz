<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name_uz');
            $table->string('name_ru');
            $table->string('name_en');
            $table->text('description_uz')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->enum('category', ['effectiveness', 'transparency', 'participation', 'accountability', 'efficiency'])->default('effectiveness');
            $table->enum('type', ['benefit', 'cost'])->default('benefit');
            $table->decimal('weight', 8, 4)->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('criteria_comparisons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('criteria_id_1');
            $table->unsignedBigInteger('criteria_id_2');
            $table->decimal('value', 8, 4)->default(1);
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreign('criteria_id_1')->references('id')->on('criteria')->cascadeOnDelete();
            $table->foreign('criteria_id_2')->references('id')->on('criteria')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria_comparisons');
        Schema::dropIfExists('criteria');
    }
};
