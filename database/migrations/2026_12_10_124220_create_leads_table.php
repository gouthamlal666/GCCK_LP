<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Form fields
            $table->string('full_name');
            $table->string('work_email');
            $table->string('phone', 40);
            $table->string('company');
            $table->string('team_size', 20);
            $table->string('hq_country', 60)->nullable();
            $table->string('roles')->nullable();
            $table->boolean('consent')->default(false);

            // Where and how the lead came in
            $table->string('form_location', 20)->default('footer'); // footer | popup
            $table->string('page_url', 500)->nullable();
            $table->string('landing_url', 500)->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('utm_term')->nullable();
            $table->string('gclid')->nullable();
            $table->string('fbclid')->nullable();
            $table->string('li_fat_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();

            // Admin follow-up
            $table->string('status', 20)->default('new'); // new | contacted | qualified | won | lost
            $table->text('notes')->nullable();
            $table->timestamp('contacted_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
            $table->index('work_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
