<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crewkit_teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('plan')->default('free');
            $table->string('billing_status')->nullable();
            $table->unsignedInteger('max_users')->default(2);
            $table->string('stripe_customer_id')->nullable()->index();
            $table->string('stripe_subscription_id')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crewkit_teams');
    }
};
