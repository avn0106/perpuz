<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('book_id')->constrained()->onDelete('cascade');
                $table->foreignId('member_id')->constrained()->onDelete('cascade');
                $table->tinyInteger('rating')->unsigned();
                $table->text('comment')->nullable();
                $table->timestamps();
                $table->unique(['book_id', 'member_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
