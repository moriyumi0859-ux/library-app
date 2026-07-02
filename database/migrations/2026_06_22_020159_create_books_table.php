<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');           // タイトル
            $table->string('author');          // 著者
            $table->string('isbn')->unique();  // ISBN（重複不可）
            $table->integer('total_count')->default(1);     // 総冊数
            $table->integer('available_count')->default(1); // 貸出可能冊数
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
