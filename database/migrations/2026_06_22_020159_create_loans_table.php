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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // 利用者ID
            $table->foreignId('book_id')->constrained()->cascadeOnDelete(); // 本のID
            $table->date('loan_date');          // 貸出日
            $table->date('due_date');           // 返却期限
            $table->date('return_date')->nullable(); // 返却日（返却前はnull）
            $table->string('status')->default('貸出中'); // 貸出中／延滞／返却済み
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
