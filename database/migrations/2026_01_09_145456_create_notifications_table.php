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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('registered_users')->onDelete('cascade');
            $table->string('type'); // borrow, recommend, reserve, overdue, return
            $table->string('title');
            $table->text('message');
            $table->foreignId('related_id')->nullable(); // ID of related record (book, borrow, etc)
            $table->string('related_type')->nullable(); // Type of related record
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
