<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        
        Schema::create('task_states', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
        });
        
        DB::table('task_states')->insert([
            ['name' => 'Creado'],
            ['name' => 'Documentado'],
            ['name' => 'Desarrollo'],
            ['name' => 'QA'],
            ['name' => 'Implementacion'],
        ]);
        
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('state_id')
                  ->nullable()
                  ->constrained('task_states')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
        });
        
        $createdId = DB::table('task_states')->where('name', 'Creado')->value('id');
        DB::table('tasks')->update(['state_id' => $createdId]);
        
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('state_id')
                  ->nullable(false)
                  ->change();
        });
    }

    public function down(): void
    {
        
        Schema::table('tasks', function (Blueprint $table) {
            
            $table->dropConstrainedForeignId('state_id');
        });
        
        Schema::dropIfExists('task_states');
    }
};
