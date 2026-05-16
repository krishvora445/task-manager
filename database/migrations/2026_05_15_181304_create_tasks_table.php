<?php

use App\Models\Project;
use App\Models\User;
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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // 1. Foreign Key: The Project this task belongs to
            $table->foreignIdFor(project::class)->constrained()->cascadeOnDelete();

            // 2. Foreign Key: The User assigned to do this task
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

            // 3. Task Details
            $table->string('task_name');
            $table->boolean('is_completed')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
