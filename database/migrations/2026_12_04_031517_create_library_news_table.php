<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('Pengumuman');
            $table->date('published_date');
            $table->string('image')->nullable();
            $table->text('content');
            $table->boolean('is_demo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_news');
    }
};
