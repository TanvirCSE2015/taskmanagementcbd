<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('project_name')->charset('utf8mb4')->collation('utf8mb4_unicode_ci');
            $table->text('project_description')->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['pending','approved','in_progress', 'completed'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->decimal('current_progress', 5, 2)->default(0);
            $table->decimal('completion_percentage', 5, 2)->default(0);
            $table->decimal('budget', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
