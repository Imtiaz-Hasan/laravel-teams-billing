<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crewkit_team_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('crewkit_teams')->cascadeOnDelete();
            $table->string('email')->index();
            $table->string('role')->default('member');
            $table->string('token', 64)->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crewkit_team_invitations');
    }
};
