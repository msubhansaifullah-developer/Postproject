<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('likes', function (Blueprint $table) {
        $table->renameColumn('liked_by', 'user_id');
    });

    Schema::table('likes', function (Blueprint $table) {
        $table->unique(['user_id', 'post_id']); // prevent duplicates
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            //
        });
    }
};
