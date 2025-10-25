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
            $table->uuid('id')->primary();
            $table->uuid('owner_id');
            $table->uuid('team_id')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('client')->nullable();
            $table->decimal('budget', 10, 2)->nullable();
            $table->string('budget_currency')->default('USD');
            $table->timestamp('deadline')->nullable();
            $table->string('tag')->default('Pending');
            $table->string('tag_color')->default('#808080');
            $table->boolean('on_hold')->default(false);
            $table->timestamps();

            
            $table->foreign('owner_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('team_id')->references('id')->on('teams')->nullOnDelete();
            $table->unique(['owner_id', 'title']);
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
