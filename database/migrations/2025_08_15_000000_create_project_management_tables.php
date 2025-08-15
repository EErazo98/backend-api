<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // users
        /*Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->text('email')->unique();
            $table->text('password');
            $table->bigInteger('age');
        });

        // projects
        Schema::create('projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('name');
            $table->text('description')->nullable();
        });

        // tasks
        Schema::create('tasks', function (Blueprint $table) {
            $table->bigIncrements('id');
            
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->text('title');
            $table->text('description')->nullable();
            
            $table->index('project_id', 'idx_tasks_project');
        });
        
        Schema::create('task_assignments', function (Blueprint $table) {
            
            $table->foreignId('task_id')
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
                  
            $table->primary(['task_id', 'user_id']);
            
            $table->index('user_id', 'idx_assignments_user');
        });*/
    }

    public function down(): void
    {
        // Borrar en orden inverso de dependencias
       // Schema::dropIfExists('task_assignments');
        //Schema::dropIfExists('tasks');
        //Schema::dropIfExists('projects');
        //Schema::dropIfExists('users');
    }
};
