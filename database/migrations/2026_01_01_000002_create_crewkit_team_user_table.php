<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crewkit_team_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('crewkit_teams')->cascadeOnDelete();
            $table->string('user_id')->index();
            $table->string('role')->default('member');
            $table->timestamps();

            $table->unique(['team_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crewkit_team_user');
    }
};
