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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('model_type')->index();
            $table->unsignedBigInteger('model_id')->index();
            $table->string('file_name');                    
            $table->string('file_path');                    
            $table->string('file_type')->nullable();       
            $table->string('extension', 10)->nullable();   
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('disk')->default('public');    
            $table->string('visibility')->default('public');
            $table->timestamp('uploaded_at')->nullable();
            
            $table->softDeletes();
            $table->timestamps();

            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};