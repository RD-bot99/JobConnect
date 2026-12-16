<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_profile_id')
                ->constrained('company_profiles')
                ->cascadeOnDelete();
            $table->string('title', 180)->index();
            $table->text('description');
            $table->string('city', 120)->index();
            $table->enum('contract_type', ['CDI', 'CDD', 'Stage'])->index();
            $table->string('salary', 120)->nullable();
            $table->text('requirements');
            $table->enum('status', ['published', 'closed'])->default('published')->index();
            $table->date('publication_date')->index();
            $table->date('deadline')->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
