<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('blog_name');
            $table->text('author_bio')->nullable();
            $table->string('avatar_url')->nullable();
            
            // Campos para las variables CSS dinámicas de personalización
            $table->string('bg_color')->default('#ffffff');
            $table->string('text_color')->default('#333333');
            $table->string('accent_color')->default('#007bff');
            $table->string('font_family')->default('sans-serif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_settings');
    }
};