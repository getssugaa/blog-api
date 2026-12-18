<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->foreignId('follower_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('following_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->timestampTz('followed_at')->useCurrent();
            $table->primary(['follower_id','following_id']);
        });
        DB::statement(
            'ALTER TABLE follows ADD CONSTRAINT follows_no_self_follow CHECK (follower_id <> following_id)'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
