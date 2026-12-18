<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('slug', 120)->unique();
            $table->string('category', 60); // Laravel, React / Next.js, Fullstack / ML, UI/UX & Mobile, Web Dasar
            $table->string('role', 120);
            $table->string('period', 60)->nullable();
            $table->string('summary', 255);
            $table->text('description');
            $table->json('tech_stack');
            $table->json('highlights');
            $table->string('github_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
